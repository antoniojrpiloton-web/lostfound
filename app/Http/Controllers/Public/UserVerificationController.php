<?php

namespace App\Http\Controllers\Public;

use App\Enums\IdentityVerificationStatus;
use App\Http\Controllers\Controller;
use App\Services\Audit\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UserVerificationController extends Controller
{
    public const ID_TYPES = [
        'PhilSys National ID',
        'Passport',
        "Driver's License",
        'UMID / SSS / GSIS ID',
        'PRC / Postal / Voter ID',
        'Student / Employee ID',
    ];

    public function __construct(public AuditService $auditService) {}

    public function show(Request $request): View
    {
        $user = $request->user();
        $idTypes = self::ID_TYPES;

        return view('public.verification.show', compact('user', 'idTypes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'identity_id_type' => ['required', 'string', 'max:60', Rule::in(self::ID_TYPES)],
            'identity_id_number_last4' => ['required', 'string', 'min:3', 'max:12'],
            'identity_document' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ]);

        $user = $request->user();
        $file = $request->file('identity_document');
        $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'jpg');
        $uuid = (string) Str::uuid();
        $path = "user-verifications/{$user->id}/{$uuid}.{$ext}";

        if ($user->identity_document_path && Storage::disk('local')->exists($user->identity_document_path)) {
            Storage::disk('local')->delete($user->identity_document_path);
        }

        Storage::disk('local')->putFileAs("user-verifications/{$user->id}", $file, "{$uuid}.{$ext}");

        $user->forceFill([
            'identity_verification_status' => IdentityVerificationStatus::Pending,
            'identity_id_type' => $validated['identity_id_type'],
            'identity_id_number_last4' => trim($validated['identity_id_number_last4']),
            'identity_document_path' => $path,
            'identity_submitted_at' => now(),
            'identity_verified_by' => null,
            'identity_verified_at' => null,
            'identity_rejection_reason' => null,
        ])->save();

        $this->auditService->record(
            action: 'user.identity_submitted',
            auditable: $user,
            newValues: [
                'identity_id_type' => $user->identity_id_type,
                'identity_id_number_last4' => $user->identity_id_number_last4,
                'identity_verification_status' => IdentityVerificationStatus::Pending->value,
            ],
            actor: $user,
            request: $request,
        );

        return redirect()->route('verification.show')
            ->with('status', __('Your Valid ID has been submitted and is now pending institutional verification.'));
    }

    public function downloadDocument(Request $request): StreamedResponse
    {
        $user = $request->user();
        if (! $user->identity_document_path || ! Storage::disk('local')->exists($user->identity_document_path)) {
            abort(404);
        }

        return Storage::disk('local')->response($user->identity_document_path);
    }
}
