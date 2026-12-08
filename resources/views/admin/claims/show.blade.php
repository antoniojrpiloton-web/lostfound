@extends('layouts.admin')

@section('eyebrow', __('Claim Verification'))
@section('title', $claim->reference_no)

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => __('Workspace'), 'url' => route('admin.dashboard')],
        ['label' => __('Claims'), 'url' => route('admin.claims.index')],
        ['label' => $claim->reference_no],
    ]" />
@endsection

@section('content')
    @pushOnce('styles')
    <style>
        .blf-soft-tabs {
            display: flex;
            gap: 0.25rem;
            padding: 0.25rem;
            border-radius: 8px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
        }

        .blf-soft-tabs .nav-link {
            flex: 1 1 0;
            border-radius: 6px;
            padding: 0.38rem 0.5rem;
            font-size: 0.8rem;
            font-weight: 500;
            color: #475569;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            transition: background-color 0.14s ease, color 0.14s ease, border-color 0.14s ease;
        }

        .blf-soft-tabs .nav-link:hover {
            color: #0f172a;
            background: #f1f5f9;
            border-color: #cbd5e1;
        }

        .blf-soft-tabs .nav-link.active {
            background: #eff6ff;
            color: #1d4ed8;
            border-color: #bfdbfe;
            font-weight: 600;
        }

        .blf-soft-tabs .nav-link.blf-tab-amber.active {
            background: #fffbeb;
            color: #b45309;
            border-color: #fde68a;
        }

        .blf-soft-tabs .nav-link.blf-tab-danger.active {
            background: #fef2f2;
            color: #b91c1c;
            border-color: #fecaca;
        }
    </style>
    @endPushOnce

    @pushOnce('styles')
    <style>
        .blf-soft-tabs {
            display: flex;
            gap: 0.25rem;
            padding: 0.25rem;
            border-radius: 8px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
        }

        .blf-soft-tabs .nav-link {
            flex: 1 1 0;
            border-radius: 6px;
            padding: 0.38rem 0.5rem;
            font-size: 0.8rem;
            font-weight: 500;
            color: #475569;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            transition: background-color 0.14s ease, color 0.14s ease, border-color 0.14s ease;
        }

        .blf-soft-tabs .nav-link:hover {
            color: #0f172a;
            background: #f1f5f9;
            border-color: #cbd5e1;
        }

        .blf-soft-tabs .nav-link.active {
            background: #eff6ff;
            color: #1d4ed8;
            border-color: #bfdbfe;
            font-weight: 600;
        }

        .blf-soft-tabs .nav-link.blf-tab-amber.active {
            background: #fffbeb;
            color: #b45309;
            border-color: #fde68a;
        }

        .blf-soft-tabs .nav-link.blf-tab-danger.active {
            background: #fef2f2;
            color: #b91c1c;
            border-color: #fecaca;
        }
    </style>
    @endPushOnce

    @php
        $claimantIdStatus = $claim->claimant?->identity_verification_status ?? \App\Enums\IdentityVerificationStatus::Unverified;
        $isPendingDecision = in_array($claim->status, [
            App\Enums\ClaimStatus::Submitted,
            App\Enums\ClaimStatus::UnderReview,
            App\Enums\ClaimStatus::InfoRequested,
        ], true);
    @endphp

    <div class="blf-panel-card p-3 p-md-4 mb-3">
        <div class="d-flex flex-wrap align-items-start justify-content-between gap-3">
            <div class="min-w-0">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <x-status-badge :status="$claim->status" />
                    <span class="badge bg-light text-secondary border font-monospace">
                        {{ __('Attempt :n / :max', ['n' => $claim->attempt_number ?? 1, 'max' => $maxAttempts]) }}
                    </span>
                    @if ($claim->verification_score !== null)
                        <span class="badge {{ $claim->verification_score >= 75 ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }} border">
                            {{ __('Score:') }} {{ $claim->verification_score }}%
                        </span>
                    @endif
                </div>

                <h2 class="h5 fw-bold text-navy mb-1">
                    {{ $claim->itemReport?->item_name }}
                    @if ($claim->itemReport)
                        <a href="{{ route('admin.reports.show', $claim->itemReport) }}" class="text-decoration-none ms-1">
                            <code class="fs-6">{{ $claim->itemReport->reference_no }}</code>
                        </a>
                    @endif
                </h2>

                <div class="small text-secondary d-flex flex-wrap align-items-center gap-2">
                    <span>
                        <i class="bi bi-person me-1" aria-hidden="true"></i>
                        <strong class="text-navy">{{ $claim->claimant?->name }}</strong>
                        ({{ $claim->claimant?->email }})
                    </span>
                    <span class="badge {{ $claimantIdStatus->badgeClass() }}">{{ __($claimantIdStatus->label()) }}</span>
                    @if ($claim->claimant?->identity_document_path)
                        <a href="{{ route('admin.user_verifications.document', $claim->claimant) }}" target="_blank" class="text-decoration-none">
                            {{ __('Inspect Valid ID') }}
                        </a>
                    @endif
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                @if ($claim->recovery)
                    <a href="{{ route('admin.recoveries.receipt_pdf', $claim->recovery) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i>{{ __('Turnover Receipt PDF') }}
                    </a>
                @endif
                <a href="{{ route('admin.claims.index') }}" class="btn btn-sm btn-light border text-navy">
                    <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>{{ __('Back to Claims') }}
                </a>
            </div>
        </div>
    </div>

    <div class="row g-3 align-items-start">
        <div class="col-lg-8">
            <div class="blf-panel-card p-3 p-md-4 mb-3">
                <h3 class="h6 fw-semibold text-navy mb-3">{{ __('Ownership Proof & Details') }}</h3>

                <div class="mb-3">
                    <div class="small text-secondary mb-1">{{ __('Ownership Description') }}</div>
                    <div class="p-3 rounded-2 bg-light border small text-navy">
                        {{ $claim->ownership_description }}
                    </div>
                </div>

                <div class="mb-3">
                    <div class="small text-secondary mb-1">{{ __('Distinguishing Proof') }}</div>
                    <div class="p-3 rounded-2 bg-light border small text-navy" style="white-space: pre-line;">{{ $claim->distinguishing_details }}</div>
                </div>

                @if ($claim->lostReport || $claim->pickup_mode)
                    <div class="row g-3 pt-2 border-top small">
                        @if ($claim->lostReport)
                            <div class="col-md-6">
                                <div class="text-secondary mb-1">{{ __('Linked Lost Report') }}</div>
                                <div class="text-navy fw-medium">
                                    <code>{{ $claim->lostReport->reference_no }}</code> — {{ $claim->lostReport->item_name }}
                                </div>
                            </div>
                        @endif

                        @if ($claim->pickup_mode)
                            <div class="col-md-6">
                                <div class="text-secondary mb-1">{{ __('Pickup Arrangement') }}</div>
                                <div>
                                    @if ($claim->pickup_mode === 'next_day_booth')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">{{ __('Next-Day Police Booth Bring-Back') }}</span>
                                    @else
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ __('Owner Pickup at Police Station') }}</span>
                                    @endif
                                    @if ($claim->pickup_location)
                                        <div class="text-navy fw-medium mt-1">{{ $claim->pickup_location }}</div>
                                    @endif
                                    @if ($claim->turnover_scheduled_at)
                                        <div class="text-secondary mt-1">{{ __('Scheduled:') }} {{ $claim->turnover_scheduled_at->format('M d, Y h:i A') }}</div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                @endif

                @if ($claim->evidence->isNotEmpty())
                    <div class="mt-3 pt-3 border-top">
                        <div class="small fw-semibold text-navy mb-2">
                            {{ __('Submitted Evidence Files') }}
                            <span class="badge bg-light text-secondary border ms-1">{{ $claim->evidence->count() }}</span>
                        </div>
                        <div class="d-grid gap-2">
                            @foreach ($claim->evidence as $file)
                                <div class="d-flex align-items-center justify-content-between gap-2 px-3 py-2 rounded-2 bg-light border small">
                                    <span class="text-truncate min-w-0" title="{{ $file->original_name }}">
                                        <i class="bi bi-file-earmark-lock me-1 text-ocean" aria-hidden="true"></i>{{ $file->original_name }}
                                    </span>
                                    <a href="{{ route('admin.claims.evidence', [$claim, $file]) }}" target="_blank" class="btn btn-sm btn-outline-primary flex-shrink-0 py-0 px-2">
                                        {{ __('Inspect') }}
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="blf-panel-card overflow-hidden">
                <div class="px-3 pt-2 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <ul class="nav nav-tabs border-bottom-0 small" id="claimActivityTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-medium py-2" id="tab-history-btn" data-bs-toggle="tab" data-bs-target="#tab-history" type="button" role="tab" aria-controls="tab-history" aria-selected="true">
                                {{ __('Claim History') }}
                                <span class="badge bg-light text-secondary border ms-1">{{ $claim->histories->count() }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-medium py-2" id="tab-attempts-btn" data-bs-toggle="tab" data-bs-target="#tab-attempts" type="button" role="tab" aria-controls="tab-attempts" aria-selected="false">
                                {{ __('Verification Log') }}
                                <span class="badge bg-light text-secondary border ms-1">{{ $claim->verificationAttempts->count() }}</span>
                            </button>
                        </li>
                    </ul>
                    <a href="{{ route('admin.verification_records.index') }}" class="small text-decoration-none pb-2">{{ __('All Records') }}</a>
                </div>

                <div class="tab-content" id="claimActivityTabsContent">
                    <div class="tab-pane fade show active" id="tab-history" role="tabpanel" aria-labelledby="tab-history-btn">
                        <div class="list-group list-group-flush">
                            @forelse ($claim->histories as $history)
                                <div class="list-group-item px-3 py-2 small">
                                    <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                        <div class="d-flex align-items-center gap-2">
                                            <x-status-badge :status="$history->to_status" />
                                            @if ($history->changer)
                                                <span class="text-navy fw-medium">{{ $history->changer->name }}</span>
                                            @endif
                                        </div>
                                        <span class="text-secondary" style="font-size: 0.72rem;">{{ $history->created_at?->format('M d, Y h:i A') }}</span>
                                    </div>
                                    @if ($history->remarks)
                                        <div class="text-secondary">{{ $history->remarks }}</div>
                                    @endif
                                </div>
                            @empty
                                <div class="p-3 small text-secondary">{{ __('No claim history recorded yet.') }}</div>
                            @endforelse
                        </div>
                    </div>

                    <div class="tab-pane fade" id="tab-attempts" role="tabpanel" aria-labelledby="tab-attempts-btn">
                        <div class="list-group list-group-flush">
                            @forelse ($claim->verificationAttempts as $attempt)
                                <div class="list-group-item px-3 py-2 small">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="fw-medium text-navy">{{ __('Attempt #:n', ['n' => $attempt->attempt_number]) }} · {{ str_replace('_', ' ', ucfirst($attempt->action)) }}</span>
                                        <span class="text-secondary" style="font-size: 0.72rem;">{{ $attempt->attempted_at?->format('M d, Y h:i A') }}</span>
                                    </div>
                                    @if ($attempt->score !== null)
                                        <div class="mb-1"><span class="badge bg-info-subtle text-info-emphasis border">{{ __('Checklist Score:') }} {{ $attempt->score }}%</span></div>
                                    @endif
                                    @if (is_array($attempt->checklist) && count($attempt->checklist) > 0)
                                        <div class="d-flex flex-wrap gap-1 mb-1">
                                            @foreach ($attempt->checklist as $key => $passed)
                                                <span class="badge {{ $passed ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}" style="font-size: 0.65rem;">
                                                    <i class="bi {{ $passed ? 'bi-check' : 'bi-x' }}" aria-hidden="true"></i>
                                                    {{ str_replace('_', ' ', ucfirst($key)) }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                    @if ($attempt->remarks)
                                        <div class="text-secondary">{{ $attempt->remarks }}</div>
                                    @endif
                                </div>
                            @empty
                                <div class="p-3 small text-secondary">{{ __('No verification attempts logged.') }}</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            @can('decide', $claim)
                @if ($isPendingDecision)
                    <div class="blf-panel-card p-3 mb-3">
                        <h3 class="h6 fw-semibold text-navy mb-2">{{ __('Decision') }}</h3>

                        <ul class="nav blf-soft-tabs mb-3" id="decisionTabs" role="tablist">
                            <li class="nav-item flex-fill" role="presentation">
                                <button class="nav-link active w-100" id="decision-approve-tab" data-bs-toggle="pill" data-bs-target="#decision-approve-pane" type="button" role="tab" aria-controls="decision-approve-pane" aria-selected="true">
                                    {{ __('Approve') }}
                                </button>
                            </li>
                            <li class="nav-item flex-fill" role="presentation">
                                <button class="nav-link blf-tab-danger w-100" id="decision-reject-tab" data-bs-toggle="pill" data-bs-target="#decision-reject-pane" type="button" role="tab" aria-controls="decision-reject-pane" aria-selected="false">
                                    {{ __('Reject') }}
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" id="decisionTabsContent">
                            <div class="tab-pane fade show active" id="decision-approve-pane" role="tabpanel" aria-labelledby="decision-approve-tab">
                                <form method="POST" action="{{ route('admin.claims.approve', $claim) }}">
                                    @csrf
                                    @method('PATCH')

                                    <div class="bg-light border rounded-2 p-2 mb-3 small">
                                        <div class="fw-medium text-navy mb-1">{{ __('Verification Checklist') }}</div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="checklist[ownership_match]" value="1" id="chk_own" checked>
                                            <label class="form-check-label" for="chk_own">{{ __('Ownership narrative matches') }}</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="checklist[distinguishing_match]" value="1" id="chk_dist" checked>
                                            <label class="form-check-label" for="chk_dist">{{ __('Distinguishing details confirmed') }}</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="checklist[evidence_verified]" value="1" id="chk_evid" @checked($claim->evidence->isNotEmpty())>
                                            <label class="form-check-label" for="chk_evid">{{ __('Supporting proof verified') }}</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="checklist[identity_verified]" value="1" id="chk_id" @checked($claim->claimant?->hasVerifiedIdentity())>
                                            <label class="form-check-label text-secondary" for="chk_id">{{ __('ID verified (or check at venue)') }}</label>
                                        </div>
                                    </div>

                                    <div class="mb-2">
                                        <label class="form-label small fw-medium mb-1">{{ __('Pickup Arrangement') }}</label>
                                        <select name="pickup_mode" class="form-select form-select-sm mb-2">
                                            <option value="station_pickup">{{ __('Owner Pickup at Police Station') }}</option>
                                            <option value="next_day_booth">{{ __('Next-Day Police Booth Bring-Back') }}</option>
                                        </select>
                                        <input type="text" name="pickup_location" class="form-control form-control-sm" value="{{ $claim->itemReport?->booth_location }}" placeholder="{{ __('Station or Booth (e.g. Station 2 Tent)') }}">
                                    </div>

                                    <div class="mb-2">
                                        <label class="form-label small fw-medium mb-1">{{ __('Schedule Turnover (Optional)') }}</label>
                                        <input type="datetime-local" name="turnover_scheduled_at" class="form-control form-control-sm">
                                    </div>

                                    <div class="mb-3">
                                        <input type="text" name="remarks" class="form-control form-control-sm" placeholder="{{ __('Approval remarks (optional)') }}">
                                    </div>

                                    <button type="submit" class="btn btn-sm btn-success w-100 fw-medium">{{ __('Approve Claim') }}</button>
                                </form>
                            </div>

                            <div class="tab-pane fade" id="decision-reject-pane" role="tabpanel" aria-labelledby="decision-reject-tab">
                                <form method="POST" action="{{ route('admin.claims.reject', $claim) }}" data-confirm="{{ __('Reject this ownership claim?') }}" data-confirm-title="{{ __('Reject Claim') }}" data-confirm-button="{{ __('Reject') }}">
                                    @csrf
                                    @method('PATCH')
                                    <div class="mb-3">
                                        <label class="form-label small fw-medium mb-1">{{ __('Rejection Reason') }} <span class="text-danger">*</span></label>
                                        <textarea name="remarks" rows="3" class="form-control form-control-sm" placeholder="{{ __('Explain why this claim is rejected...') }}" required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-sm btn-outline-danger w-100 fw-medium">{{ __('Reject Claim') }}</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
            @endcan

            @php
                $canRecordRecovery = auth()->user()?->hasPermission('recovery.record') ?? false;
                $canRejectAtVenue = auth()->user()?->can('decide', $claim) ?? false;
            @endphp
            @if ($claim->status === App\Enums\ClaimStatus::Approved && ! $claim->recovery && ($canRecordRecovery || $canRejectAtVenue))
                <div class="blf-panel-card p-3 mb-3">
                    <h3 class="h6 fw-semibold text-navy mb-2">
                        <i class="bi bi-person-vcard text-primary me-1" aria-hidden="true"></i>{{ __('Venue Verification') }}
                    </h3>

                    <ul class="nav blf-soft-tabs mb-3" id="venueTabs" role="tablist">
                        @if ($canRecordRecovery)
                            <li class="nav-item flex-fill" role="presentation">
                                <button class="nav-link active w-100" id="venue-release-tab" data-bs-toggle="pill" data-bs-target="#venue-release-pane" type="button" role="tab" aria-controls="venue-release-pane" aria-selected="true">
                                    {{ __('Release Item') }}
                                </button>
                            </li>
                        @endif
                        <li class="nav-item flex-fill" role="presentation">
                            <button class="nav-link blf-tab-amber w-100 {{ $canRecordRecovery ? '' : 'active' }}" id="venue-reschedule-tab" data-bs-toggle="pill" data-bs-target="#venue-reschedule-pane" type="button" role="tab" aria-controls="venue-reschedule-pane" aria-selected="{{ $canRecordRecovery ? 'false' : 'true' }}">
                                {{ __('Reschedule') }}
                            </button>
                        </li>
                        @if ($canRejectAtVenue)
                            <li class="nav-item flex-fill" role="presentation">
                                <button class="nav-link blf-tab-danger w-100" id="venue-reject-tab" data-bs-toggle="pill" data-bs-target="#venue-reject-pane" type="button" role="tab" aria-controls="venue-reject-pane" aria-selected="false">
                                    {{ __('Failed Verification') }}
                                </button>
                            </li>
                        @endif
                    </ul>

                    <div class="tab-content" id="venueTabsContent">
                        @if ($canRecordRecovery)
                            <div class="tab-pane fade show active" id="venue-release-pane" role="tabpanel" aria-labelledby="venue-release-tab">
                                <p class="small text-secondary mb-3">{{ __('Inspect the claimant\'s original Valid ID at the venue. Record ID type and last 4 digits only.') }}</p>

                                <form method="POST" action="{{ route('admin.claims.recovery.store', $claim) }}">
                                    @csrf
                                    <div class="mb-2">
                                        <label class="form-label small fw-medium mb-1">{{ __('Receiving Claimant Name') }}</label>
                                        <input type="text" name="received_by_name" value="{{ $claim->claimant?->name }}" class="form-control form-control-sm" required>
                                    </div>
                                    <div class="row g-2 mb-2">
                                        <div class="col-7">
                                            <label class="form-label small fw-medium mb-1">{{ __('Valid ID Type') }}</label>
                                            <input type="text" name="id_type" list="venueValidIdTypes" class="form-control form-control-sm" placeholder="Passport / PhilSys" required>
                                            <datalist id="venueValidIdTypes">
                                                <option value="PhilSys / National ID"></option>
                                                <option value="Passport"></option>
                                                <option value="Driver's License"></option>
                                                <option value="UMID / SSS / GSIS"></option>
                                                <option value="PRC ID"></option>
                                                <option value="Postal ID"></option>
                                                <option value="Voter's ID"></option>
                                                <option value="School / Company ID"></option>
                                            </datalist>
                                        </div>
                                        <div class="col-5">
                                            <label class="form-label small fw-medium mb-1">{{ __('Last 4 Digits') }}</label>
                                            <input type="text" name="id_last4" maxlength="10" class="form-control form-control-sm" placeholder="4821" required>
                                        </div>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="id_verified_in_person" id="id_verified_in_person" value="1" required>
                                        <label class="form-check-label small fw-medium text-navy" for="id_verified_in_person">{{ __('Physical Valid ID inspected & verified at venue') }}</label>
                                    </div>
                                    <input type="hidden" name="verification_outcome" value="verified">
                                    <div class="mb-2">
                                        <textarea name="remarks" rows="2" class="form-control form-control-sm" placeholder="{{ __('Turnover remarks (optional)') }}"></textarea>
                                    </div>
                                    @if (auth()->user()?->hasPermission('recovery.confirm'))
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" name="confirm_now" id="confirm_now" value="1" checked>
                                            <label class="form-check-label small" for="confirm_now">{{ __('Confirm recovery immediately') }}</label>
                                        </div>
                                    @endif
                                    <button type="submit" class="btn btn-sm btn-primary w-100 fw-medium">{{ __('Verify ID & Release Item') }}</button>
                                </form>
                            </div>
                        @endif

                        <div class="tab-pane fade {{ $canRecordRecovery ? '' : 'show active' }}" id="venue-reschedule-pane" role="tabpanel" aria-labelledby="venue-reschedule-tab">
                            <p class="small text-secondary mb-3">
                                {{ __('Keep this claim approved and move the pickup date, time, or venue (e.g., if the owner requested a reschedule or forgot their Valid ID).') }}
                            </p>
                            <form method="POST" action="{{ route('admin.claims.reschedule', $claim) }}">
                                @csrf
                                @method('PATCH')
                                <div class="mb-2">
                                    <label class="form-label small fw-medium mb-1">{{ __('Pickup Arrangement') }}</label>
                                    <select name="pickup_mode" class="form-select form-select-sm mb-2">
                                        <option value="station_pickup" @selected($claim->pickup_mode !== 'next_day_booth')>{{ __('Owner Pickup at Police Station') }}</option>
                                        <option value="next_day_booth" @selected($claim->pickup_mode === 'next_day_booth')>{{ __('Next-Day Police Booth Bring-Back') }}</option>
                                    </select>
                                    <input type="text" name="pickup_location" class="form-control form-control-sm" value="{{ $claim->pickup_location ?: $claim->itemReport?->booth_location }}" placeholder="{{ __('Station or Booth (e.g. Station 2 Tent)') }}">
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-medium mb-1">{{ __('New Pickup Date & Time') }} <span class="text-danger">*</span></label>
                                    <input type="datetime-local" name="turnover_scheduled_at" value="{{ $claim->turnover_scheduled_at?->format('Y-m-d\TH:i') }}" class="form-control form-control-sm" required>
                                </div>
                                <div class="mb-3">
                                    <textarea name="remarks" rows="2" class="form-control form-control-sm" placeholder="{{ __('Reason for reschedule (optional, e.g. Owner requested tomorrow morning)') }}"></textarea>
                                </div>
                                <button type="submit" class="btn btn-sm btn-outline-warning text-dark w-100 fw-medium">{{ __('Update Pickup Schedule') }}</button>
                            </form>
                        </div>

                        @if ($canRejectAtVenue)
                            <div class="tab-pane fade" id="venue-reject-pane" role="tabpanel" aria-labelledby="venue-reject-tab">
                                <p class="small text-secondary mb-3">
                                    {{ __('Use this if the claimant inspected the item and it is not theirs, failed ID/ownership verification, or was a no-show. The item will automatically return to In Custody.') }}
                                </p>
                                <form method="POST" action="{{ route('admin.claims.reject', $claim) }}" data-confirm="{{ __('Close this claim and return the item to In Custody?') }}" data-confirm-title="{{ __('Close Claim at Venue') }}" data-confirm-button="{{ __('Confirm & Return to Custody') }}">
                                    @csrf
                                    @method('PATCH')
                                    <div class="mb-2">
                                        <label for="venueFailPreset" class="form-label small fw-medium mb-1">{{ __('Outcome / Reason') }}</label>
                                        <select
                                            id="venueFailPreset"
                                            class="form-select form-select-sm"
                                            onchange="const el = document.getElementById('venueFailRemarks'); if (this.value && el) { el.value = this.value; el.focus(); }"
                                        >
                                            <option value="">{{ __('Select a standard reason (optional)...') }}</option>
                                            <option value="{{ __('Wrong item upon physical inspection — claimant confirmed the item is not theirs (honest mistake).') }}">{{ __('Wrong item / honest mistake upon inspection') }}</option>
                                            <option value="{{ __('Failed in-person ownership verification — claimant could not unlock device or confirm distinguishing details.') }}">{{ __('Could not prove ownership / unlock device') }}</option>
                                            <option value="{{ __('Failed Valid ID verification — presented ID did not match claimant or no valid ID was presented.') }}">{{ __('Valid ID mismatch / not presented') }}</option>
                                            <option value="{{ __('Claimant did not appear for the scheduled pickup (no-show).') }}">{{ __('No-show after scheduled pickup') }}</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="venueFailRemarks" class="form-label small fw-medium mb-1">{{ __('Officer Notes / Details') }} <span class="text-danger">*</span></label>
                                        <textarea id="venueFailRemarks" name="remarks" rows="3" class="form-control form-control-sm" placeholder="{{ __('Select a preset above or enter specific venue inspection remarks...') }}" required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-sm btn-outline-danger w-100 fw-medium">{{ __('Reject Claim & Return Item to Custody') }}</button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            @if ($claim->recovery)
                <div class="blf-panel-card p-3 mb-3 small">
                    <h3 class="h6 fw-semibold text-navy mb-2">{{ __('Physical Turnover Record') }}</h3>
                    <div class="d-grid gap-1">
                        <div><span class="text-secondary">{{ __('Received By:') }}</span> <strong class="text-navy">{{ $claim->recovery->received_by_name }}</strong></div>
                        <div><span class="text-secondary">{{ __('Verified ID:') }}</span> <strong class="text-navy">{{ $claim->recovery->id_type }} ****{{ $claim->recovery->id_last4 }}</strong></div>
                        <div><span class="text-secondary">{{ __('Turnover Date:') }}</span> <span class="text-navy">{{ $claim->recovery->turnover_at?->format('M d, Y h:i A') }}</span></div>
                    </div>
                </div>
            @endif

            @if (auth()->user()?->hasPermission('claim.request_info') || auth()->user()?->hasPermission('claim.approve'))
                @include('admin.partials.owner-contact-card', [
                    'title' => __('Claimant Direct Contact'),
                    'recipientName' => $claim->claimant?->name,
                    'phone' => $claim->contact_phone_enc ?: $claim->lostReport?->contact_phone_enc,
                    'altContact' => $claim->alternate_contact_enc,
                    'email' => $claim->claimant?->email,
                    'preferences' => $claim->lostReport?->contact_preferences,
                ])
            @endif
        </div>
    </div>

    <x-claim-chat
        chat-id="adminClaimChat"
        :reference-no="$claim->reference_no"
        :messages="$chatMessages"
        :send-url="route('admin.claims.request_info', $claim)"
        :poll-url="route('admin.claims.messages', $claim)"
        method="PATCH"
        field-name="remarks"
        :can-send="$chatOpen && auth()->user()?->can('requestInfo', $claim)"
        :allow-attachments="false"
        :title="$claim->claimant?->name ?? __('Claimant')"
        :placeholder="__('Write a message...')"
        :submit-label="__('Send')"
    />
@endsection
