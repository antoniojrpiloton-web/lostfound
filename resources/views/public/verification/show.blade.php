@extends('layouts.public')

@section('title', __('Identity Verification'))

@section('content')
    @php
        $status = $user->identity_verification_status ?? \App\Enums\IdentityVerificationStatus::Unverified;
    @endphp

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div>
                    <div class="blf-page-eyebrow">{{ __('Account Security & Claimant Verification') }}</div>
                    <h1 class="h4 text-navy fw-bold mb-0">{{ __('Identity Verification') }}</h1>
                </div>
                <a href="{{ route('claims.mine') }}" class="btn btn-sm btn-light bg-white border text-navy">{{ __('My Claims') }}</a>
            </div>

            @if (session('status'))
                <div class="alert alert-success small py-2 px-3">{{ session('status') }}</div>
            @endif

            <div class="blf-panel-card p-4 mb-3">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom">
                    <div>
                        <div class="small text-secondary">{{ __('Current Verification Status') }}</div>
                        <div class="fw-semibold text-navy">{{ $user->name }} ({{ $user->email }})</div>
                    </div>
                    <span class="badge {{ $status->badgeClass() }} px-3 py-2">
                        <i class="bi {{ $status === \App\Enums\IdentityVerificationStatus::Verified ? 'bi-patch-check-fill' : 'bi-shield-exclamation' }} me-1" aria-hidden="true"></i>
                        {{ __($status->label()) }}
                    </span>
                </div>

                @if ($status === \App\Enums\IdentityVerificationStatus::Verified)
                    <div class="alert alert-success small mb-0">
                        <i class="bi bi-check-circle-fill me-1" aria-hidden="true"></i>
                        {{ __('Your Valid ID (:type ending in :last4) has been verified by institutional staff on :date. You are cleared to submit ownership claims.', [
                            'type' => $user->identity_id_type ?? 'Valid ID',
                            'last4' => $user->identity_id_number_last4 ?? '****',
                            'date' => $user->identity_verified_at?->format('M d, Y') ?? 'record',
                        ]) }}
                    </div>
                @elseif ($status === \App\Enums\IdentityVerificationStatus::Pending)
                    <div class="alert alert-warning small mb-3">
                        <i class="bi bi-hourglass-split me-1" aria-hidden="true"></i>
                        {{ __('Your Valid ID (:type ending in :last4) is currently queued for institutional review.', [
                            'type' => $user->identity_id_type ?? 'Valid ID',
                            'last4' => $user->identity_id_number_last4 ?? '****',
                        ]) }}
                        @if ($user->identity_document_path)
                            <a href="{{ route('verification.document') }}" target="_blank" class="ms-2 fw-semibold">{{ __('View Uploaded ID') }}</a>
                        @endif
                    </div>
                @elseif ($status === \App\Enums\IdentityVerificationStatus::Rejected)
                    <div class="alert alert-danger small mb-3">
                        <div class="fw-semibold"><i class="bi bi-x-circle-fill me-1" aria-hidden="true"></i>{{ __('Previous ID Submission Rejected') }}</div>
                        <div>{{ $user->identity_rejection_reason ?: __('Please upload a clearer, valid photo ID.') }}</div>
                    </div>
                @else
                    <div class="alert alert-info small mb-3">
                        <i class="bi bi-info-circle-fill me-1" aria-hidden="true"></i>
                        {{ __('To protect found property from fraudulent claims, claimants must submit a Valid ID for verification before filing ownership claims.') }}
                    </div>
                @endif

                @if ($status !== \App\Enums\IdentityVerificationStatus::Verified)
                    <form method="POST" action="{{ route('verification.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3 mb-3">
                            <div class="col-md-7">
                                <label for="identity_id_type" class="form-label small fw-medium">{{ __('Government / School ID Type') }} <span class="text-danger">*</span></label>
                                <select id="identity_id_type" name="identity_id_type" class="form-select form-select-sm @error('identity_id_type') is-invalid @enderror" required>
                                    <option value="">{{ __('Select ID Type...') }}</option>
                                    @foreach ($idTypes as $type)
                                        <option value="{{ $type }}" @selected(old('identity_id_type', $user->identity_id_type) === $type)>{{ $type }}</option>
                                    @endforeach
                                </select>
                                @error('identity_id_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-5">
                                <label for="identity_id_number_last4" class="form-label small fw-medium">{{ __('Last 4 Characters of ID No.') }} <span class="text-danger">*</span></label>
                                <input id="identity_id_number_last4" name="identity_id_number_last4" type="text" maxlength="12" value="{{ old('identity_id_number_last4', $user->identity_id_number_last4) }}" class="form-control form-control-sm @error('identity_id_number_last4') is-invalid @enderror" placeholder="{{ __('e.g. 4821') }}" required>
                                <div class="form-text">{{ __('Only the last 4 characters are stored for privacy.') }}</div>
                                @error('identity_id_number_last4') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="identity_document" class="form-label small fw-medium">{{ __('Clear Photo or Scan of Valid ID (JPG, PNG, WEBP, or PDF, max 5MB)') }} <span class="text-danger">*</span></label>
                            <input id="identity_document" name="identity_document" type="file" accept="image/jpeg,image/png,image/webp,application/pdf" class="form-control form-control-sm @error('identity_document') is-invalid @enderror" required>
                            @error('identity_document') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary btn-sm px-4">
                                <i class="bi bi-shield-check me-1" aria-hidden="true"></i>{{ __('Submit ID for Verification') }}
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection
