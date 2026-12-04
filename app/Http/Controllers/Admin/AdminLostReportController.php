<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ItemStatus;
use App\Enums\ReportType;
use App\Enums\VerificationStatus;
use App\Exceptions\ImageValidationException;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Public\UserVerificationController;
use App\Http\Requests\Admin\StoreAdminLostReportRequest;
use App\Models\ItemReport;
use App\Models\Organization;
use App\Services\MasterData\MasterDataCacheService;
use App\Services\Matching\VisualSearchService;
use App\Services\Reports\ImageValidationClient;
use App\Services\Reports\LostReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminLostReportController extends Controller
{
    public function __construct(
        public MasterDataCacheService $masterData,
        public LostReportService $lostReportService,
        public ImageValidationClient $imageValidator,
        public VisualSearchService $visualSearch,
    ) {}

    public function create(Request $request): View
    {
        $user = $request->user();

        $categories = $this->masterData->categories();
        $barangays = $this->masterData->barangays();
        $locations = $this->masterData->locations();
        $organizations = $user->isPlatformSuperAdmin()
            ? $this->masterData->organizations()
            : Organization::query()->whereKey($user->organizationId())->get();
        $idTypes = UserVerificationController::ID_TYPES;

        return view('admin.reports.create-lost', compact('categories', 'barangays', 'locations', 'organizations', 'idTypes'));
    }

    public function precheck(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'photos' => ['nullable', 'array', 'max:3'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'keyword' => ['nullable', 'string', 'max:150'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        $uploadedPhotos = $request->hasFile('photos')
            ? array_values(array_filter((array) $request->file('photos')))
            : ($request->hasFile('photo') ? [$request->file('photo')] : []);

        $keyword = trim((string) ($validated['keyword'] ?? ''));
        $categoryId = ! empty($validated['category_id']) ? (int) $validated['category_id'] : null;

        if ($uploadedPhotos === [] && $keyword === '' && $categoryId === null) {
            return response()->json([
                'message' => __('Please upload a photo, enter a keyword, or select a category to check first.'),
            ], 422);
        }

        $imageCheck = null;
        $matches = [];
        $seenIds = [];

        if ($uploadedPhotos !== []) {
            $validation = $this->imageValidator->validate($uploadedPhotos[0]);
            $imageCheck = [
                'status' => $validation['status']->value,
                'messages' => $validation['messages'],
            ];

            $visualOutcome = $this->visualSearch->searchPublicItemsByPhotos($uploadedPhotos, ReportType::Found->value, 6);
            foreach ($visualOutcome['results'] as $entry) {
                $found = $entry['report'];
                $found->loadMissing('images');
                $thumb = $found->images->sortByDesc('is_primary')->first();
                $seenIds[$found->id] = true;
                $matches[] = [
                    'reference_no' => $found->reference_no,
                    'item_name' => $found->item_name,
                    'category' => $found->category?->label(),
                    'location' => $found->location?->name ?? $found->location_details ?? $found->barangay?->name,
                    'occurred_date' => $found->occurred_date?->format('M d, Y'),
                    'score' => (int) round($entry['similarity'] * 100),
                    'match_type' => 'visual',
                    'image_url' => $thumb ? route('admin.images.preview', $thumb) : null,
                    'url' => route('admin.reports.show', $found),
                ];
            }
        }

        if ($keyword !== '' || $categoryId !== null) {
            $query = ItemReport::query()
                ->with(['category', 'barangay', 'location', 'images'])
                ->where('type', ReportType::Found)
                ->where('verification_status', VerificationStatus::Verified)
                ->whereIn('item_status', [ItemStatus::InCustody->value, ItemStatus::AwaitingTurnover->value])
                ->latest('occurred_date');

            if ($categoryId !== null) {
                $query->where('category_id', $categoryId);
            }

            if ($keyword !== '') {
                $like = '%'.strtolower($keyword).'%';
                $query->where(function ($builder) use ($like): void {
                    $builder->whereRaw('LOWER(item_name) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(search_text) LIKE ?', [$like]);
                });
            }

            foreach ($query->limit(6)->get() as $found) {
                if (isset($seenIds[$found->id])) {
                    continue;
                }
                $seenIds[$found->id] = true;
                $thumb = $found->images->sortByDesc('is_primary')->first();
                $matches[] = [
                    'reference_no' => $found->reference_no,
                    'item_name' => $found->item_name,
                    'category' => $found->category?->label(),
                    'location' => $found->location?->name ?? $found->location_details ?? $found->barangay?->name,
                    'occurred_date' => $found->occurred_date?->format('M d, Y'),
                    'score' => null,
                    'match_type' => 'metadata',
                    'image_url' => $thumb ? route('admin.images.preview', $thumb) : null,
                    'url' => route('admin.reports.show', $found),
                ];
            }
        }

        return response()->json([
            'image_check' => $imageCheck,
            'matches' => $matches,
            'has_matches' => $matches !== [],
        ]);
    }

    public function store(StoreAdminLostReportRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        if (! $user->isPlatformSuperAdmin()) {
            $validated['handling_organization_id'] = $user->organizationId();
        }

        $ownerParts = array_filter([
            ! empty($validated['owner_name']) ? __('Owner: :name', ['name' => trim((string) $validated['owner_name'])]) : null,
            ! empty($validated['owner_email']) ? __('Email: :email', ['email' => trim((string) $validated['owner_email'])]) : null,
        ]);

        if ($ownerParts !== []) {
            $walkInNote = '['.implode(' | ', $ownerParts).']';
            $existingRemarks = trim((string) ($validated['remarks'] ?? ''));
            $validated['remarks'] = $existingRemarks !== '' ? $walkInNote."\n".$existingRemarks : $walkInNote;
        }

        $photos = $request->file('photos', []);

        try {
            $report = $this->lostReportService->submit(
                reporter: $user,
                data: $validated,
                photos: is_array($photos) ? $photos : [],
                request: $request,
                encodedOnBehalf: true,
            );
        } catch (ImageValidationException $exception) {
            return back()->withInput()->withErrors(['photos' => $exception->messages[0] ?? $exception->getMessage()]);
        }

        return redirect()
            ->route('admin.reports.show', $report)
            ->with('status', __('Lost item report :ref has been registered.', ['ref' => $report->reference_no]));
    }
}
