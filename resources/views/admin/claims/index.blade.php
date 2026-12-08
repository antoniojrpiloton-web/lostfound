@extends('layouts.admin')

@section('eyebrow', __('Operations'))
@section('title', __('Claims'))

@section('breadcrumbs')
    <x-breadcrumbs :items="[['label' => __('Workspace'), 'url' => route('admin.dashboard')], ['label' => __('Claims')]]" />
@endsection

@section('actions')
    <div class="d-flex flex-wrap gap-2">
        @include('admin.partials.export-buttons', ['dataset' => 'claims', 'filterForm' => '#claimsFilterForm'])
    </div>
@endsection

@section('content')
    @php
        $activeStatus = $statusFilter ?? request('status', '');
        $quickTabs = [
            ['key' => '', 'label' => __('All Claims'), 'count' => $statusCounts['all'] ?? 0],
            ['key' => 'active', 'label' => __('Active'), 'count' => $statusCounts['active'] ?? 0],
            ['key' => 'approved', 'label' => __('Approved'), 'count' => $statusCounts['approved'] ?? 0],
            ['key' => 'completed', 'label' => __('Completed'), 'count' => $statusCounts['completed'] ?? 0],
            ['key' => 'withdrawn', 'label' => __('Withdrawn'), 'count' => $statusCounts['withdrawn'] ?? 0],
            ['key' => 'rejected', 'label' => __('Rejected'), 'count' => $statusCounts['rejected'] ?? 0],
        ];
    @endphp

    <div class="d-flex flex-wrap gap-2 mb-3">
        @foreach ($quickTabs as $tab)
            @php
                $isActive = $activeStatus === $tab['key'];
                $tabUrl = route('admin.claims.index', array_filter(array_merge(request()->except('page'), ['status' => $tab['key'] !== '' ? $tab['key'] : null])));
            @endphp
            <a
                href="{{ $tabUrl }}"
                class="btn btn-sm d-inline-flex align-items-center gap-2 {{ $isActive ? 'btn-primary' : 'btn-light bg-white border text-navy' }}"
            >
                <span>{{ $tab['label'] }}</span>
                <span class="badge rounded-pill {{ $isActive ? 'bg-white text-primary' : 'bg-light text-secondary border' }}">{{ $tab['count'] }}</span>
            </a>
        @endforeach
    </div>

    <div class="blf-panel-card overflow-hidden">
        <form id="claimsFilterForm" method="GET" action="{{ route('admin.claims.index') }}" class="blf-table-toolbar">
            <div class="small text-secondary">
                {{ $activeStatus === 'withdrawn'
                    ? __('Masterlist of ownership claims withdrawn by claimants.')
                    : __('Verify private ownership proof before approving physical turnover.') }}
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <select name="status" class="form-select form-select-sm" style="width: auto;">
                    <option value="">{{ __('All Claim Statuses') }}</option>
                    <option value="active" @selected($activeStatus === 'active')>{{ __('Active (Pending / Approved)') }}</option>
                    @foreach (App\Enums\ClaimStatus::cases() as $status)
                        <option value="{{ $status->value }}" @selected($activeStatus === $status->value)>{{ ucwords(str_replace('_', ' ', $status->value)) }}</option>
                    @endforeach
                </select>
                @include('admin.partials.date-category-filters', ['showCategory' => true])
            </div>
        </form>

        <div class="table-responsive">
            <table
                class="table blf-table table-hover mb-0 w-100"
                data-datatable-url="{{ route('admin.datatables.claims') }}"
                data-datatable-filter="#claimsFilterForm"
                data-datatable-total="{{ $claims->total() }}"
                data-datatable-order-col="5"
                data-datatable-order-dir="desc"
            >
                <thead>
                    <tr>
                        <th>{{ __('Action') }}</th>
                        <th>{{ __('Claimant') }}</th>
                        <th>{{ __('Found Item') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Claim Ref') }}</th>
                        <th>{{ __('Submitted') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($claims as $claim)
                        <tr>
                            <td class="text-nowrap">
                                <a href="{{ route('admin.claims.show', $claim) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1" aria-hidden="true"></i>{{ __('Review') }}
                                </a>
                            </td>
                            <td>
                                @php $rowPhone = $claim->contact_phone_enc ?: $claim->lostReport?->contact_phone_enc; @endphp
                                <div class="fw-medium text-navy">{{ $claim->claimant?->name }}</div>
                                <div class="small text-secondary">{{ $claim->claimant?->email }}</div>
                                @if ($rowPhone)
                                    <div class="small text-primary"><i class="bi bi-telephone me-1" aria-hidden="true"></i>{{ $rowPhone }}</div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-medium text-navy">{{ $claim->itemReport?->item_name }}</div>
                                <code class="small text-primary">{{ $claim->itemReport?->reference_no }}</code>
                            </td>
                            <td><x-status-badge :status="$claim->status" /></td>
                            <td><code class="small text-secondary">{{ $claim->reference_no }}</code></td>
                            <td class="small text-secondary">{{ $claim->submitted_at?->format('M d, Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
