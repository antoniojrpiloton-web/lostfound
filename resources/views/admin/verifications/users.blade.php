@extends('layouts.admin')

@section('eyebrow', __('User Verification'))
@section('title', __('Claimant Identity Verifications'))

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => __('Workspace'), 'url' => route('admin.dashboard')],
        ['label' => __('Identity Verifications')],
    ]" />
@endsection

@section('content')
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="blf-panel-card p-3">
                <div class="small text-secondary">{{ __('Pending Review') }}</div>
                <div class="h4 fw-bold text-warning-emphasis mb-0">{{ $counts['pending'] }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="blf-panel-card p-3">
                <div class="small text-secondary">{{ __('ID Verified Users') }}</div>
                <div class="h4 fw-bold text-success mb-0">{{ $counts['verified'] }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="blf-panel-card p-3">
                <div class="small text-secondary">{{ __('Rejected Submissions') }}</div>
                <div class="h4 fw-bold text-danger mb-0">{{ $counts['rejected'] }}</div>
            </div>
        </div>
    </div>

    <div class="blf-panel-card mb-3 p-3">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="btn-group btn-group-sm">
                <a href="{{ route('admin.user_verifications.index') }}" class="btn {{ !$statusFilter ? 'btn-primary' : 'btn-light border' }}">{{ __('All') }}</a>
                <a href="{{ route('admin.user_verifications.index', ['status' => 'pending']) }}" class="btn {{ $statusFilter === 'pending' ? 'btn-primary' : 'btn-light border' }}">{{ __('Pending') }}</a>
                <a href="{{ route('admin.user_verifications.index', ['status' => 'verified']) }}" class="btn {{ $statusFilter === 'verified' ? 'btn-primary' : 'btn-light border' }}">{{ __('Verified') }}</a>
                <a href="{{ route('admin.user_verifications.index', ['status' => 'rejected']) }}" class="btn {{ $statusFilter === 'rejected' ? 'btn-primary' : 'btn-light border' }}">{{ __('Rejected') }}</a>
            </div>
            <a href="{{ route('admin.verification_records.index') }}" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-journal-check me-1" aria-hidden="true"></i>{{ __('View Claim Verification Records') }}
            </a>
        </div>
    </div>

    <div class="blf-panel-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>{{ __('User') }}</th>
                        <th>{{ __('ID Type & Last 4') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Submitted') }}</th>
                        <th>{{ __('Document') }}</th>
                        <th class="text-end">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $account)
                        @php $idStatus = $account->identity_verification_status ?? \App\Enums\IdentityVerificationStatus::Unverified; @endphp
                        <tr>
                            <td>
                                <div class="fw-semibold text-navy">{{ $account->name }}</div>
                                <div class="text-secondary">{{ $account->email }}</div>
                            </td>
                            <td>
                                <div>{{ $account->identity_id_type ?? '—' }}</div>
                                @if ($account->identity_id_number_last4)
                                    <code class="text-secondary">****{{ $account->identity_id_number_last4 }}</code>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $idStatus->badgeClass() }}">{{ __($idStatus->label()) }}</span>
                                @if ($account->identity_rejection_reason)
                                    <div class="text-danger mt-1" style="font-size: 0.72rem;">{{ $account->identity_rejection_reason }}</div>
                                @endif
                            </td>
                            <td>{{ $account->identity_submitted_at?->format('M d, Y H:i') ?? '—' }}</td>
                            <td>
                                @if ($account->identity_document_path)
                                    <a href="{{ route('admin.user_verifications.document', $account) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-file-earmark-person me-1" aria-hidden="true"></i>{{ __('Inspect ID') }}
                                    </a>
                                @else
                                    <span class="text-secondary">—</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if ($idStatus !== \App\Enums\IdentityVerificationStatus::Verified)
                                    <form method="POST" action="{{ route('admin.user_verifications.approve', $account) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success">{{ __('Verify ID') }}</button>
                                    </form>
                                @endif
                                @if ($idStatus === \App\Enums\IdentityVerificationStatus::Pending)
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="collapse" data-bs-target="#rejectUser{{ $account->id }}">
                                        {{ __('Reject') }}
                                    </button>
                                    <div class="collapse mt-2 text-start" id="rejectUser{{ $account->id }}">
                                        <form method="POST" action="{{ route('admin.user_verifications.reject', $account) }}" class="d-flex gap-1">
                                            @csrf
                                            @method('PATCH')
                                            <input type="text" name="reason" class="form-control form-control-sm" placeholder="{{ __('Reason (e.g. blurry ID)...') }}" required>
                                            <button type="submit" class="btn btn-sm btn-danger flex-shrink-0">{{ __('Confirm') }}</button>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-secondary">{{ __('No identity verification submissions found.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="p-3 border-top">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
