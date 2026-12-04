@extends('layouts.admin')

@section('eyebrow', __('Verification Audit'))
@section('title', __('Item Verification Records & Attempts'))

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => __('Workspace'), 'url' => route('admin.dashboard')],
        ['label' => __('Verification Records')],
    ]" />
@endsection

@section('content')
    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3">
            <div class="blf-panel-card p-3">
                <div class="small text-secondary">{{ __('Total Attempts Logged') }}</div>
                <div class="h4 fw-bold text-navy mb-0">{{ $stats['total'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="blf-panel-card p-3">
                <div class="small text-secondary">{{ __('Verified & Approved') }}</div>
                <div class="h4 fw-bold text-success mb-0">{{ $stats['approved'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="blf-panel-card p-3">
                <div class="small text-secondary">{{ __('Rejected Attempts') }}</div>
                <div class="h4 fw-bold text-danger mb-0">{{ $stats['rejected'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="blf-panel-card p-3">
                <div class="small text-secondary">{{ __('Info Requested') }}</div>
                <div class="h4 fw-bold text-warning-emphasis mb-0">{{ $stats['info_requested'] }}</div>
            </div>
        </div>
    </div>

    <div class="blf-panel-card p-3 mb-3">
        <form method="GET" action="{{ route('admin.verification_records.index') }}" class="d-flex flex-wrap align-items-center gap-2">
            <input type="search" name="q" value="{{ $search }}" class="form-control form-control-sm flex-grow-1" style="min-width: 220px;" placeholder="{{ __('Search claim ref, item ref, item name, or claimant...') }}">
            <select name="status" class="form-select form-select-sm" style="width: auto;">
                <option value="">{{ __('All Outcomes') }}</option>
                <option value="submitted" @selected($status === 'submitted')>{{ __('Submitted') }}</option>
                <option value="under_review" @selected($status === 'under_review')>{{ __('Under Review') }}</option>
                <option value="info_requested" @selected($status === 'info_requested')>{{ __('Info Requested') }}</option>
                <option value="approved" @selected($status === 'approved')>{{ __('Approved') }}</option>
                <option value="rejected" @selected($status === 'rejected')>{{ __('Rejected') }}</option>
                <option value="withdrawn" @selected($status === 'withdrawn')>{{ __('Withdrawn') }}</option>
            </select>
            @include('admin.partials.date-category-filters', ['showCategory' => true, 'showReset' => false])
            <a href="{{ route('admin.verification_records.index') }}" class="btn btn-sm btn-light border">{{ __('Reset') }}</a>
            <a href="{{ route('admin.user_verifications.index') }}" class="btn btn-sm btn-outline-secondary ms-auto">{{ __('ID Verifications') }}</a>
        </form>
    </div>

    <div class="blf-panel-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>{{ __('Timestamp') }}</th>
                        <th>{{ __('Attempt') }}</th>
                        <th>{{ __('Found Item & Claim') }}</th>
                        <th>{{ __('Claimant') }}</th>
                        <th>{{ __('Checklist & Score') }}</th>
                        <th>{{ __('Result & Verifier') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($attempts as $attempt)
                        <tr>
                            <td class="text-nowrap">{{ $attempt->attempted_at?->format('M d, Y H:i') }}</td>
                            <td>
                                <span class="badge bg-light text-navy border font-monospace">#{{ $attempt->attempt_number }}</span>
                                <div class="text-secondary mt-1" style="font-size: 0.72rem;">{{ str_replace('_', ' ', ucfirst($attempt->action)) }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold text-navy">{{ $attempt->itemReport?->item_name }}</div>
                                <div class="text-secondary">
                                    <code>{{ $attempt->itemReport?->reference_no }}</code>
                                    @if ($attempt->claim)
                                        · <a href="{{ route('admin.claims.show', $attempt->claim) }}">{{ $attempt->claim->reference_no }}</a>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div>{{ $attempt->claimant?->name }}</div>
                                <div class="text-secondary" style="font-size: 0.72rem;">{{ $attempt->claimant?->email }}</div>
                            </td>
                            <td>
                                @if ($attempt->score !== null)
                                    <span class="badge {{ $attempt->score >= 75 ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }} border mb-1">
                                        {{ __('Score:') }} {{ $attempt->score }}%
                                    </span>
                                @endif
                                @if (is_array($attempt->checklist) && count($attempt->checklist) > 0)
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach ($attempt->checklist as $key => $passed)
                                            <span class="badge {{ $passed ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}" style="font-size: 0.65rem;">
                                                <i class="bi {{ $passed ? 'bi-check' : 'bi-x' }}" aria-hidden="true"></i>
                                                {{ str_replace('_', ' ', ucfirst($key)) }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-secondary">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary border">{{ ucfirst(str_replace('_', ' ', $attempt->status)) }}</span>
                                @if ($attempt->verifier)
                                    <div class="text-secondary mt-1" style="font-size: 0.72rem;">{{ __('By:') }} {{ $attempt->verifier->name }}</div>
                                @endif
                                @if ($attempt->remarks)
                                    <div class="text-secondary text-truncate" style="max-width: 240px;" title="{{ $attempt->remarks }}">{{ $attempt->remarks }}</div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-secondary">{{ __('No verification attempts recorded yet.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($attempts->hasPages())
            <div class="p-3 border-top">{{ $attempts->links() }}</div>
        @endif
    </div>
@endsection
