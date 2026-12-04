<?php

namespace App\Http\Controllers\Admin;

use App\Enums\IdentityVerificationStatus;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Audit\AuditService;
use App\Services\Notifications\NotificationDispatcher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminUserVerificationController extends Controller
{
    public function __construct(
        public AuditService $auditService,
        public NotificationDispatcher $notifications,
    ) {}

    public function index(Request $request): View
    {
        $statusFilter = $request->query('status');
        $query = User::query()
            ->with('identityVerifier')
            ->where(function ($q): void {
                $q->whereIn('identity_verification_status', [
                    IdentityVerificationStatus::Pending->value,
                    IdentityVerificationStatus::Verified->value,
                    IdentityVerificationStatus::Rejected->value,
                ])->orWhereNotNull('identity_document_path');
            })
            ->orderByRaw("CASE identity_verification_status WHEN 'pending' THEN 0 WHEN 'rejected' THEN 1 WHEN 'verified' THEN 2 ELSE 3 END")
            ->latest('identity_submitted_at');

        if (is_string($statusFilter) && in_array($statusFilter, IdentityVerificationStatus::values(), true)) {
            $query->where('identity_verification_status', $statusFilter);
        }

        $users = $query->paginate(15)->withQueryString();

        $counts = [
            'pending' => User::query()->where('identity_verification_status', IdentityVerificationStatus::Pending->value)->count(),
            'verified' => User::query()->where('identity_verification_status', IdentityVerificationStatus::Verified->value)->count(),
            'rejected' => User::query()->where('identity_verification_status', IdentityVerificationStatus::Rejected->value)->count(),
        ];

        return view('admin.verifications.users', compact('users', 'statusFilter', 'counts'));
    }

    public function downloadDocument(User $user): StreamedResponse
    {
        if (! $user->identity_document_path || ! Storage::disk('local')->exists($user->identity_document_path)) {
            abort(404);
        }

        return Storage::disk('local')->response($user->identity_document_path);
    }

    public function approve(Request $request, User $user): RedirectResponse
    {
        $actor = $request->user();
        $oldStatus = $user->identity_verification_status?->value;

        $user->forceFill([
            'identity_verification_status' => IdentityVerificationStatus::Verified,
            'identity_verified_by' => $actor?->id,
            'identity_verified_at' => now(),
            'identity_rejection_reason' => null,
        ])->save();

        $this->auditService->record(
            action: 'user.identity_approved',
            auditable: $user,
            oldValues: ['identity_verification_status' => $oldStatus],
            newValues: ['identity_verification_status' => IdentityVerificationStatus::Verified->value],
            actor: $actor,
            request: $request,
        );

        $this->notifications->send(
            recipient: $user,
            eventKey: 'user.identity_verified',
            title: __('Identity Verified'),
            body: __('Your Valid ID has been verified. You may now submit ownership claims on found items.'),
            actionUrl: route('verification.show'),
        );

        return redirect()->route('admin.user_verifications.index')
            ->with('status', __('User :name has been ID-verified.', ['name' => $user->name]));
    }

    public function reject(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        $actor = $request->user();
        $oldStatus = $user->identity_verification_status?->value;

        $user->forceFill([
            'identity_verification_status' => IdentityVerificationStatus::Rejected,
            'identity_verified_by' => $actor?->id,
            'identity_verified_at' => now(),
            'identity_rejection_reason' => trim($validated['reason']),
        ])->save();

        $this->auditService->record(
            action: 'user.identity_rejected',
            auditable: $user,
            oldValues: ['identity_verification_status' => $oldStatus],
            newValues: [
                'identity_verification_status' => IdentityVerificationStatus::Rejected->value,
                'reason' => $validated['reason'],
            ],
            actor: $actor,
            request: $request,
        );

        $this->notifications->send(
            recipient: $user,
            eventKey: 'user.identity_rejected',
            title: __('Identity Verification Rejected'),
            body: __('Your submitted Valid ID could not be verified: :reason', ['reason' => trim($validated['reason'])]),
            actionUrl: route('verification.show'),
        );

        return redirect()->route('admin.user_verifications.index')
            ->with('status', __('User identity verification rejected.'));
    }
}
