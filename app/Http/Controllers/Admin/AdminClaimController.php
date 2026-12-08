<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ClaimStatus;
use App\Http\Controllers\Controller;
use App\Models\Claim;
use App\Models\ClaimEvidence;
use App\Services\Claims\ClaimService;
use App\Services\MasterData\AdminListFilterService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminClaimController extends Controller
{
    public function __construct(
        public ClaimService $claimService,
        public AdminListFilterService $listFilters,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAnyInstitutional', Claim::class);

        $user = $request->user();

        $baseQuery = Claim::query();

        if (! $user->isPlatformSuperAdmin()) {
            $orgId = $user->organizationId();
            $baseQuery->whereHas('itemReport', function ($q) use ($orgId): void {
                $q->where('custody_organization_id', $orgId)
                    ->orWhere('handling_organization_id', $orgId);
            });
        }

        $activeStatuses = [
            ClaimStatus::Submitted->value,
            ClaimStatus::UnderReview->value,
            ClaimStatus::InfoRequested->value,
            ClaimStatus::Approved->value,
        ];

        $statusCounts = [
            'all' => (clone $baseQuery)->count(),
            'active' => (clone $baseQuery)->whereIn('status', $activeStatuses)->count(),
            'approved' => (clone $baseQuery)->where('status', ClaimStatus::Approved->value)->count(),
            'completed' => (clone $baseQuery)->where('status', ClaimStatus::Completed->value)->count(),
            'rejected' => (clone $baseQuery)->where('status', ClaimStatus::Rejected->value)->count(),
            'withdrawn' => (clone $baseQuery)->where('status', ClaimStatus::Withdrawn->value)->count(),
        ];

        $query = (clone $baseQuery)
            ->with(['itemReport.barangay', 'itemReport.custodyOrganization', 'claimant', 'lostReport'])
            ->latest('submitted_at');

        $statusFilter = $request->string('status')->toString();
        if ($statusFilter === 'active') {
            $query->whereIn('status', $activeStatuses);
        } elseif ($statusFilter !== '' && in_array($statusFilter, ClaimStatus::values(), true)) {
            $query->where('status', $statusFilter);
        }

        $this->listFilters->applyCategoryFilter($query, $request, ['itemReport']);
        $this->listFilters->applyDateRangeFilter($query, $request, 'submitted_at', true);

        $claims = $query->paginate(15)->withQueryString();

        return view('admin.claims.index', compact('claims', 'statusCounts', 'statusFilter'));
    }

    public function show(Request $request, Claim $claim): View
    {
        Gate::authorize('viewInstitutional', $claim);

        $claim->load([
            'itemReport.category',
            'itemReport.barangay',
            'itemReport.custodyOrganization',
            'lostReport',
            'claimant.identityVerifier',
            'decider',
            'evidence',
            'histories' => fn ($query) => $query->with('changer')->latest('created_at'),
            'verificationAttempts' => fn ($query) => $query->with('verifier')->latest('attempted_at'),
        ]);

        $maxAttempts = $this->claimService->maxVerificationAttempts();
        $chatMessages = ClaimService::buildChatMessages($claim, (int) $request->user()->id, isAdmin: true);
        $chatOpen = ClaimService::isChatOpen($claim);

        return view('admin.claims.show', compact('claim', 'maxAttempts', 'chatMessages', 'chatOpen'));
    }

    public function messages(Request $request, Claim $claim): JsonResponse
    {
        Gate::authorize('viewInstitutional', $claim);

        return response()->json([
            'status' => $claim->status->value,
            'status_label' => ucwords(str_replace('_', ' ', $claim->status->value)),
            'chat_open' => ClaimService::isChatOpen($claim),
            'messages' => ClaimService::buildChatMessages($claim, (int) $request->user()->id, isAdmin: true),
        ]);
    }

    public function downloadEvidence(Claim $claim, ClaimEvidence $evidence): StreamedResponse
    {
        Gate::authorize('viewInstitutional', $claim);

        if ($evidence->claim_id !== $claim->id || ! Storage::disk('local')->exists($evidence->private_path)) {
            abort(404);
        }

        return Storage::disk('local')->response($evidence->private_path, $evidence->original_name, [
            'Content-Type' => $evidence->mime,
            'Content-Disposition' => 'inline; filename="'.$evidence->original_name.'"',
        ]);
    }

    public function requestInfo(Request $request, Claim $claim): RedirectResponse|JsonResponse
    {
        Gate::authorize('requestInfo', $claim);

        $validated = $request->validate([
            'remarks' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        $actor = $request->user();

        try {
            $updated = $this->claimService->requestAdditionalInfo($claim, $actor, $validated['remarks'], $request);
        } catch (RuntimeException $exception) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $exception->getMessage()], 422);
            }

            return redirect()->route('admin.claims.show', $claim)->withErrors(['claim' => $exception->getMessage()]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => __('Additional information requested from claimant.'),
                'status' => $updated->status->value,
                'status_label' => ucwords(str_replace('_', ' ', $updated->status->value)),
                'chat_open' => ClaimService::isChatOpen($updated),
                'messages' => ClaimService::buildChatMessages($updated, (int) $actor->id, isAdmin: true),
            ]);
        }

        return redirect()->route('admin.claims.show', $claim)->with('status', __('Additional information requested from claimant.'));
    }

    public function approve(Request $request, Claim $claim): RedirectResponse
    {
        Gate::authorize('decide', $claim);

        $validated = $request->validate([
            'turnover_scheduled_at' => ['nullable', 'date', 'after_or_equal:now'],
            'pickup_mode' => ['nullable', 'string', 'in:station_pickup,next_day_booth'],
            'pickup_location' => ['nullable', 'string', 'max:180'],
            'remarks' => ['nullable', 'string', 'max:500'],
            'checklist' => ['nullable', 'array'],
        ]);

        $actor = $request->user();

        try {
            $this->claimService->approve(
                claim: $claim,
                actor: $actor,
                turnoverScheduledAt: $validated['turnover_scheduled_at'] ?? null,
                remarks: $validated['remarks'] ?? null,
                request: $request,
                pickupMode: $validated['pickup_mode'] ?? 'station_pickup',
                pickupLocation: $validated['pickup_location'] ?? null,
                checklist: is_array($validated['checklist'] ?? null) ? $validated['checklist'] : [],
            );
        } catch (RuntimeException $exception) {
            return redirect()->route('admin.claims.show', $claim)->withErrors(['claim' => $exception->getMessage()]);
        }

        return redirect()->route('admin.claims.show', $claim)->with('status', __('Claim approved and ready for physical turnover confirmation.'));
    }

    public function reschedule(Request $request, Claim $claim): RedirectResponse
    {
        Gate::authorize('viewInstitutional', $claim);

        $actor = $request->user();
        if (! ($actor->can('decide', $claim) || $actor->hasPermission('recovery.record'))) {
            abort(403);
        }

        $validated = $request->validate([
            'pickup_mode' => ['required', 'string', 'in:station_pickup,next_day_booth'],
            'pickup_location' => ['nullable', 'string', 'max:180'],
            'turnover_scheduled_at' => ['required', 'date', 'after_or_equal:now'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $this->claimService->rescheduleTurnover(
                claim: $claim,
                actor: $actor,
                pickupMode: $validated['pickup_mode'],
                pickupLocation: $validated['pickup_location'] ?? null,
                turnoverScheduledAt: $validated['turnover_scheduled_at'],
                remarks: $validated['remarks'] ?? null,
                request: $request,
            );
        } catch (RuntimeException $exception) {
            return redirect()->route('admin.claims.show', $claim)->withErrors(['claim' => $exception->getMessage()]);
        }

        return redirect()->route('admin.claims.show', $claim)->with('status', __('Pickup schedule updated and claimant notified.'));
    }

    public function reject(Request $request, Claim $claim): RedirectResponse
    {
        Gate::authorize('decide', $claim);

        $validated = $request->validate([
            'remarks' => ['required', 'string', 'min:5', 'max:500'],
            'checklist' => ['nullable', 'array'],
        ]);

        $actor = $request->user();

        try {
            $this->claimService->reject(
                claim: $claim,
                actor: $actor,
                remarks: $validated['remarks'],
                request: $request,
                checklist: is_array($validated['checklist'] ?? null) ? $validated['checklist'] : [],
            );
        } catch (RuntimeException $exception) {
            return redirect()->route('admin.claims.show', $claim)->withErrors(['claim' => $exception->getMessage()]);
        }

        return redirect()->route('admin.claims.show', $claim)->with('status', __('Claim rejected.'));
    }
}
