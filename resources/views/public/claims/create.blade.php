@extends('layouts.public')

@section('title', __('Submit Ownership Claim'))

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div>
                    <div class="blf-page-eyebrow">{{ __('Ownership Claim') }}</div>
                    <h1 class="h4 text-navy fw-bold mb-0">{{ __('Claim Found Item') }} <code class="fs-6 ms-1">{{ $report->reference_no }}</code></h1>
                </div>
                <a href="{{ route('public.items.show', $report->reference_no) }}" class="btn btn-sm btn-light bg-white border text-navy">{{ __('Back to Item') }}</a>
            </div>

            @php
                $user = auth()->user();
                $idStatus = $user?->identity_verification_status ?? \App\Enums\IdentityVerificationStatus::Unverified;
                $needsVerification = $requireVerifiedUser && ! $user?->hasVerifiedIdentity();
                $limitReached = $remainingAttempts <= 0;
            @endphp

            <div class="blf-panel-card p-3 mb-3 small">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div>
                        <div class="fw-semibold text-navy">{{ $report->item_name }}</div>
                        <div class="text-secondary">{{ $report->category?->label() }} · {{ $report->location?->name ?: ($report->location_details ?: 'Boracay Island') }} · {{ __('Custody:') }} {{ $report->custodyOrganization?->name }}</div>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        @if ($requireVerifiedUser)
                            <span class="badge {{ $idStatus->badgeClass() }}">{{ __($idStatus->label()) }}</span>
                        @endif
                        <span class="badge {{ $limitReached ? 'bg-danger-subtle text-danger border border-danger-subtle' : 'bg-info-subtle text-info-emphasis border border-info-subtle' }}">
                            {{ __('Attempts Used:') }} {{ $attemptsUsed }} / {{ $maxAttempts }}
                        </span>
                    </div>
                </div>
            </div>

            @if ($needsVerification)
                <div class="alert alert-warning small d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <i class="bi bi-shield-exclamation me-1" aria-hidden="true"></i>
                        <strong>{{ __('Identity Verification Required:') }}</strong>
                        @if ($idStatus === \App\Enums\IdentityVerificationStatus::Pending)
                            {{ __('Your submitted Valid ID is currently awaiting institutional review.') }}
                        @else
                            {{ __('Please upload and verify your Valid ID before submitting an ownership claim.') }}
                        @endif
                    </div>
                    <a href="{{ route('verification.show') }}" class="btn btn-sm btn-warning fw-semibold">
                        <i class="bi bi-person-badge me-1" aria-hidden="true"></i>{{ __('Go to Identity Verification') }}
                    </a>
                </div>
            @else
                <div class="alert alert-info small d-flex align-items-start gap-2 mb-3">
                    <i class="bi bi-person-vcard text-primary flex-shrink-0 mt-1" aria-hidden="true"></i>
                    <div>
                        <strong>{{ __('In-Person ID Verification at Pickup Venue:') }}</strong>
                        {{ __('No Valid ID upload is required to submit this claim. Once your claim is approved, please bring an original government-issued Valid ID to the Police Station or designated pickup venue for in-person verification before item release.') }}
                    </div>
                </div>
            @endif

            @if ($limitReached)
                <div class="alert alert-danger small mb-3">
                    <i class="bi bi-lock-fill me-1" aria-hidden="true"></i>
                    {{ __('You have reached the maximum limit of :max verification attempts for this item.', ['max' => $maxAttempts]) }}
                </div>
            @endif

            <div class="blf-panel-card p-4">
                @if ($errors->any())
                    <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                        <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle me-1" aria-hidden="true"></i>{{ __('Please review the following before submitting:') }}</div>
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('claims.store', $report->reference_no) }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="ownership_description" class="form-label small fw-medium">{{ __('Proof of Ownership Description') }} <span class="text-danger">*</span></label>
                        <textarea id="ownership_description" name="ownership_description" rows="3" minlength="15" maxlength="2000" class="form-control form-control-sm @error('ownership_description') is-invalid @enderror" placeholder="{{ __('Describe when and where you lost this item and how you can prove it belongs to you (min. 15 characters).') }}" required>{{ old('ownership_description') }}</textarea>
                        @error('ownership_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="distinguishing_details" class="form-label small fw-medium">{{ __('Private Distinguishing Characteristics') }} <span class="text-danger">*</span></label>
                        <textarea id="distinguishing_details" name="distinguishing_details" rows="3" minlength="5" maxlength="1500" class="form-control form-control-sm @error('distinguishing_details') is-invalid @enderror" placeholder="{{ __('Hidden marks, serial numbers, wallpaper, contents, or details not shown publicly (min. 5 characters).') }}" required>{{ old('distinguishing_details') }}</textarea>
                        @error('distinguishing_details') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="contact_phone" class="form-label small fw-medium">{{ __('Mobile / Contact Number (For Police Call / SMS)') }}</label>
                            <input id="contact_phone" name="contact_phone" type="text" maxlength="40" value="{{ old('contact_phone') }}" class="form-control form-control-sm @error('contact_phone') is-invalid @enderror" placeholder="{{ __('e.g. +63 917 123 4567') }}">
                            @error('contact_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="alternate_contact" class="form-label small fw-medium">{{ __('Viber / WhatsApp / Messenger (Optional)') }}</label>
                            <input id="alternate_contact" name="alternate_contact" type="text" maxlength="120" value="{{ old('alternate_contact') }}" class="form-control form-control-sm @error('alternate_contact') is-invalid @enderror" placeholder="{{ __('e.g. Viber 0917... or Messenger link/handle') }}">
                            @error('alternate_contact') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    @if ($myLostReports->isNotEmpty())
                        <div class="mb-3">
                            <label for="lost_report_id" class="form-label small fw-medium">{{ __('Link Your Lost Report (Optional)') }}</label>
                            <select id="lost_report_id" name="lost_report_id" class="form-select form-select-sm" data-select2-local="1" data-placeholder="{{ __('Select your lost report (optional)') }}">
                                <option value=""></option>
                                @foreach ($myLostReports as $lost)
                                    <option value="{{ $lost->id }}" @selected((string) old('lost_report_id') === (string) $lost->id)>
                                        {{ $lost->reference_no }} — {{ $lost->item_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="mb-3">
                        <x-dropzone
                            id="evidence"
                            name="evidence[]"
                            :label="__('Supporting Ownership Evidence (Private — JPG, PNG, WEBP, or PDF, up to 3 files)')"
                            :hint="__('Drag & drop receipts, older photos, or proof of purchase. Stored privately for the reviewing institution only.')"
                            accept="image/jpeg,image/png,image/webp,application/pdf"
                            :multiple="true"
                            :max-files="3"
                        />
                    </div>

                    <div class="mb-4">
                        <label for="evidence_description" class="form-label small fw-medium">{{ __('Evidence Note (Optional)') }}</label>
                        <input id="evidence_description" name="evidence_description" type="text" value="{{ old('evidence_description') }}" class="form-control form-control-sm">
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary px-4" @disabled($needsVerification || $limitReached)>
                            <i class="bi bi-shield-check me-1" aria-hidden="true"></i>{{ __('Submit Ownership Claim') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
