@extends('layouts.public')

@section('title', __('My Claims'))

@section('content')
    @php
        $activeStatus = $statusFilter ?? request('status', '');
        $quickTabs = [
            ['key' => '', 'label' => __('All'), 'count' => $statusCounts['all'] ?? 0],
            ['key' => 'active', 'label' => __('Active'), 'count' => $statusCounts['active'] ?? 0],
            ['key' => 'completed', 'label' => __('Completed'), 'count' => $statusCounts['completed'] ?? 0],
            ['key' => 'withdrawn', 'label' => __('Withdrawn'), 'count' => $statusCounts['withdrawn'] ?? 0],
            ['key' => 'rejected', 'label' => __('Rejected'), 'count' => $statusCounts['rejected'] ?? 0],
        ];
    @endphp

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <div class="blf-page-eyebrow">{{ __('Personal History') }}</div>
            <h1 class="h4 text-navy fw-bold mb-0">{{ __('My Ownership Claims') }}</h1>
        </div>
        <a href="{{ route('public.items.index', ['type' => 'found']) }}" class="btn btn-sm btn-primary">{{ __('Browse Found Items') }}</a>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-3">
        @foreach ($quickTabs as $tab)
            @php
                $isActive = $activeStatus === $tab['key'];
                $tabUrl = route('claims.mine', $tab['key'] !== '' ? ['status' => $tab['key']] : []);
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
        <div class="table-responsive">
            <table class="table blf-table table-hover mb-0">
                <thead>
                    <tr>
                        <th>{{ __('Claim Reference') }}</th>
                        <th>{{ __('Found Item') }}</th>
                        <th>{{ __('Custody Institution') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Submitted') }}</th>
                        <th class="text-end">{{ __('Details') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($claims as $claim)
                        <tr>
                            <td><code class="fw-semibold text-navy">{{ $claim->reference_no }}</code></td>
                            <td>
                                <div class="fw-medium text-navy">{{ $claim->itemReport?->item_name }}</div>
                                <code class="small text-secondary">{{ $claim->itemReport?->reference_no }}</code>
                            </td>
                            <td class="small text-secondary">{{ $claim->itemReport?->custodyOrganization?->name ?? '—' }}</td>
                            <td><x-status-badge :status="$claim->status" /></td>
                            <td class="small text-secondary">{{ $claim->submitted_at?->format('M d, Y') }}</td>
                            <td class="text-end">
                                <a href="{{ route('claims.show_own', $claim) }}" class="btn btn-sm btn-outline-primary">{{ __('View') }}</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                @if ($activeStatus === 'withdrawn')
                                    <x-empty-state icon="bi-arrow-counterclockwise" :title="__('No withdrawn claims')" :message="__('Claims that you withdraw will appear here for your personal reference.')" />
                                @elseif ($activeStatus !== '')
                                    <x-empty-state icon="bi-funnel" :title="__('No claims match this filter')" :message="__('Switch to All to view your complete ownership claim history.')">
                                        <a href="{{ route('claims.mine') }}" class="btn btn-sm btn-outline-primary">{{ __('View All Claims') }}</a>
                                    </x-empty-state>
                                @else
                                    <x-empty-state icon="bi-patch-check" :title="__('No ownership claims submitted yet')" :message="__('Browse verified found items in custody to submit an ownership claim.')">
                                        <a href="{{ route('public.items.index', ['type' => 'found']) }}" class="btn btn-sm btn-primary">{{ __('Browse Found Items') }}</a>
                                    </x-empty-state>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($claims->hasPages())
            <div class="p-3 border-top bg-white">{{ $claims->links() }}</div>
        @endif
    </div>
@endsection
