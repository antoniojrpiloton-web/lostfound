<?php

namespace App\Http\Controllers\Public;

use App\Enums\ClaimStatus;
use App\Enums\ReportType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Public\StoreClaimRequest;
use App\Models\Claim;
use App\Models\ClaimEvidence;
use App\Models\ItemReport;
use App\Services\Claims\ClaimService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicClaimController extends Controller
{
    public function __construct(public ClaimService $claimService) {}

    public function create(Request $request, string $referenceNo): View
    {
        Gate::authorize('create', Claim::class);

        $report = ItemReport::query()
            ->publiclyVisible()
            ->with(['category', 'barangay', 'location', 'custodyOrganization'])
            ->where('reference_no', $referenceNo)
            ->firstOrFail();

        if (! $this->claimService->isReportClaimable($report)) {
            abort(403, __('This item is not currently eligible for ownership claims.'));
        }

        $user = $request->user();

        $myLostReports = ItemReport::query()
            ->where('reporter_user_id', $user->id)
            ->where('type', ReportType::Lost)
            ->latest()
            ->limit(25)
            ->get();

        $maxAttempts = $this->claimService->maxVerificationAttempts();
        $attemptsUsed = $this->claimService->attemptsUsedForItem($user, $report);
        $remainingAttempts = $this->claimService->remainingVerificationAttempts($user, $report);
        $requireVerifiedUser = $this->claimService->requireVerifiedUserForClaim();

        return view('public.claims.create', compact(
            'report',
            'myLostReports',
            'maxAttempts',
            'attemptsUsed',
            'remainingAttempts',
            'requireVerifiedUser',
        ));
    }

    public function store(StoreClaimRequest $request, string $referenceNo): RedirectResponse
    {
        $report = ItemReport::query()
            ->publiclyVisible()
            ->where('reference_no', $referenceNo)
            ->firstOrFail();

        $user = $request->user();
        $files = $request->file('evidence', []);

        try {
            $claim = $this->claimService->submit(
                claimant: $user,
                foundReport: $report,
                data: $request->validated(),
                evidenceFiles: is_array($files) ? $files : [],
                request: $request,
            );
        } catch (RuntimeException $exception) {
            return back()->withInput()->withErrors(['claim' => $exception->getMessage()]);
        }

        return redirect()
            ->route('claims.show_own', $claim)
            ->with('status', __('Claim :ref submitted for institutional verification.', ['ref' => $claim->reference_no]));
    }

    public function mine(Request $request): View
    {
        $user = $request->user();

        $baseQuery = Claim::query()->where('claimant_user_id', $user->id);

        $activeStatuses = [
            ClaimStatus::Submitted->value,
            ClaimStatus::UnderReview->value,
            ClaimStatus::InfoRequested->value,
            ClaimStatus::Approved->value,
        ];

        $statusCounts = [
            'all' => (clone $baseQuery)->count(),
            'active' => (clone $baseQuery)->whereIn('status', $activeStatuses)->count(),
            'completed' => (clone $baseQuery)->where('status', ClaimStatus::Completed->value)->count(),
            'withdrawn' => (clone $baseQuery)->where('status', ClaimStatus::Withdrawn->value)->count(),
            'rejected' => (clone $baseQuery)->where('status', ClaimStatus::Rejected->value)->count(),
        ];

        $query = (clone $baseQuery)
            ->with(['itemReport.barangay', 'itemReport.custodyOrganization'])
            ->latest('submitted_at');

        $statusFilter = $request->string('status')->toString();
        if ($statusFilter === 'active') {
            $query->whereIn('status', $activeStatuses);
        } elseif ($statusFilter !== '' && in_array($statusFilter, ClaimStatus::values(), true)) {
            $query->where('status', $statusFilter);
        }

        $claims = $query->paginate(12)->withQueryString();

        return view('public.claims.mine', compact('claims', 'statusCounts', 'statusFilter'));
    }

    public function show(Request $request, Claim $claim): View
    {
        Gate::authorize('viewOwn', $claim);

        $claim->load([
            'itemReport.category',
            'itemReport.barangay',
            'itemReport.custodyOrganization',
            'lostReport',
            'evidence',
            'histories' => fn ($query) => $query->with('changer')->latest('created_at'),
            'verificationAttempts' => fn ($query) => $query->with('verifier')->latest('attempted_at'),
        ]);

        $maxAttempts = $this->claimService->maxVerificationAttempts();
        $chatMessages = ClaimService::buildChatMessages($claim, (int) $request->user()->id);
        $chatOpen = ClaimService::isChatOpen($claim);

        return view('public.claims.show', compact('claim', 'maxAttempts', 'chatMessages', 'chatOpen'));
    }

    public function messages(Request $request, Claim $claim): JsonResponse
    {
        Gate::authorize('viewOwn', $claim);

        return response()->json([
            'status' => $claim->status->value,
            'status_label' => ucwords(str_replace('_', ' ', $claim->status->value)),
            'chat_open' => ClaimService::isChatOpen($claim),
            'messages' => ClaimService::buildChatMessages($claim, (int) $request->user()->id),
        ]);
    }

    public function downloadEvidence(Claim $claim, ClaimEvidence $evidence): StreamedResponse
    {
        Gate::authorize('viewOwn', $claim);

        if ($evidence->claim_id !== $claim->id || ! Storage::disk('local')->exists($evidence->private_path)) {
            abort(404);
        }

        return Storage::disk('local')->response($evidence->private_path, $evidence->original_name, [
            'Content-Type' => $evidence->mime,
            'Content-Disposition' => 'inline; filename="'.$evidence->original_name.'"',
        ]);
    }

    public function respond(Request $request, Claim $claim): RedirectResponse|JsonResponse
    {
        Gate::authorize('viewOwn', $claim);

        $validated = $request->validate([
            'details' => ['required', 'string', 'min:5', 'max:1500'],
            'evidence' => ['nullable', 'array', 'max:3'],
            'evidence.*' => ['file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ]);

        $user = $request->user();
        $files = $request->file('evidence', []);

        try {
            $updated = $this->claimService->respondToInfoRequest($claim, $user, $validated['details'], is_array($files) ? $files : [], $request);
        } catch (RuntimeException $exception) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $exception->getMessage()], 422);
            }

            return redirect()->route('claims.show_own', $claim)->withErrors(['claim' => $exception->getMessage()]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => __('Additional details submitted for review.'),
                'status' => $updated->status->value,
                'status_label' => ucwords(str_replace('_', ' ', $updated->status->value)),
                'chat_open' => ClaimService::isChatOpen($updated),
                'messages' => ClaimService::buildChatMessages($updated, (int) $user->id),
            ]);
        }

        return redirect()->route('claims.show_own', $claim)->with('status', __('Additional details submitted for review.'));
    }

    public function withdraw(Request $request, Claim $claim): RedirectResponse
    {
        Gate::authorize('viewOwn', $claim);

        $user = $request->user();

        try {
            $this->claimService->withdraw($claim, $user, null, $request);
        } catch (RuntimeException $exception) {
            return redirect()->route('claims.show_own', $claim)->withErrors(['claim' => $exception->getMessage()]);
        }

        return redirect()->route('claims.show_own', $claim)->with('status', __('Your claim has been withdrawn.'));
    }
}
