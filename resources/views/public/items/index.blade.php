@extends('layouts.public')

@section('title', __('Browse Lost & Found Items'))

@section('content')
    @php
        $advancedFilterKeys = ['category_id', 'location_id', 'date_from', 'date_to', 'public_status'];
        $activeAdvancedCount = collect($advancedFilterKeys)->filter(fn (string $key): bool => ! empty($filters[$key]))->count();
        $activeType = (string) ($filters['type'] ?? '');
        $activeSort = (string) ($filters['sort'] ?? (! empty($filters['q']) ? 'relevance' : 'newest'));
        $activeCategoryId = (int) ($filters['category_id'] ?? 0);
        $activeRewardOnly = ! empty($filters['reward_only']);
    @endphp

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <div class="blf-page-eyebrow">{{ __('Verified Public Listings') }}</div>
            <h1 class="h4 text-navy fw-bold mb-0">{{ __('Browse Lost & Found Items') }}</h1>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('reports.lost.create') }}" class="btn btn-sm btn-primary">{{ __('Report Lost Item') }}</a>
            <a href="{{ route('reports.found.create') }}" class="btn btn-sm btn-light bg-white border text-navy">{{ __('Report Found Item') }}</a>
        </div>
    </div>

    <form method="GET" action="{{ route('public.items.index') }}" class="mb-3">
        @if ($activeType !== '')
            <input type="hidden" name="type" value="{{ $activeType }}">
        @endif
        @if ($activeSort !== '')
            <input type="hidden" name="sort" value="{{ $activeSort }}">
        @endif

        <div class="blf-market-searchbar d-flex align-items-center gap-1 mb-2">
            <i class="bi bi-search text-secondary ms-2" aria-hidden="true"></i>
            <input
                type="search"
                name="q"
                value="{{ $filters['q'] ?? '' }}"
                class="form-control flex-grow-1"
                placeholder="{{ __('Search lost or found items (brand, color, station, reference no...)') }}"
                aria-label="{{ __('Search public items') }}"
            >
            @if ($visualSearchEnabled)
                <button
                    type="button"
                    class="btn btn-sm btn-light border-0 text-primary px-2"
                    data-bs-toggle="collapse"
                    data-bs-target="#inlineDeepSearchPanel"
                    aria-expanded="false"
                    aria-controls="inlineDeepSearchPanel"
                    title="{{ __('Search by Photo') }}"
                >
                    <i class="bi bi-camera fs-5" aria-hidden="true"></i>
                    <span class="d-none d-md-inline small fw-medium ms-1">{{ __('Search by Photo') }}</span>
                </button>
            @endif
            <button type="submit" class="btn btn-primary px-3 px-md-4 fw-medium" style="min-height: 2.35rem;">
                <i class="bi bi-search d-md-none" aria-hidden="true"></i>
                <span class="d-none d-md-inline">{{ __('Search') }}</span>
            </button>
        </div>

        @if ($topCategories->isNotEmpty())
            <div class="blf-cat-pills mb-2">
                <a
                    href="{{ route('public.items.index', array_filter(array_merge($filters, ['category_id' => null]))) }}"
                    class="blf-cat-pill {{ $activeCategoryId === 0 ? 'active' : '' }}"
                >
                    {{ __('All Categories') }}
                </a>
                @foreach ($topCategories as $cat)
                    @php
                        $isCatActive = $selectedCategory && ($selectedCategory->id === $cat->id || $selectedCategory->parent_id === $cat->id);
                    @endphp
                    <a
                        href="{{ route('public.items.index', array_filter(array_merge($filters, ['category_id' => $cat->id]))) }}"
                        class="blf-cat-pill {{ $isCatActive ? 'active' : '' }}"
                    >
                        {{ $cat->label() }}
                    </a>
                @endforeach
            </div>
        @endif

        <div class="blf-sort-bar d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <div class="btn-group btn-group-sm" role="group" aria-label="{{ __('Filter by type') }}">
                    <a href="{{ route('public.items.index', array_filter(array_merge($filters, ['type' => null]))) }}" class="btn {{ $activeType === '' ? 'btn-primary' : 'btn-light border text-navy' }}">
                        {{ __('All') }}
                    </a>
                    <a href="{{ route('public.items.index', array_filter(array_merge($filters, ['type' => 'found']))) }}" class="btn {{ $activeType === 'found' ? 'btn-primary' : 'btn-light border text-navy' }}">
                        {{ __('Found') }}
                    </a>
                    <a href="{{ route('public.items.index', array_filter(array_merge($filters, ['type' => 'lost']))) }}" class="btn {{ $activeType === 'lost' ? 'btn-primary' : 'btn-light border text-navy' }}">
                        {{ __('Lost') }}
                    </a>
                </div>

                <span class="text-secondary small d-none d-sm-inline ms-1">{{ __('Sort by') }}</span>
                <div class="d-flex flex-wrap align-items-center gap-1">
                    @if (! empty($filters['q']))
                        <a href="{{ route('public.items.index', array_filter(array_merge($filters, ['sort' => 'relevance']))) }}" class="blf-sort-btn {{ $activeSort === 'relevance' ? 'active' : '' }}">
                            {{ __('Relevant') }}
                        </a>
                    @endif
                    <a href="{{ route('public.items.index', array_filter(array_merge($filters, ['sort' => 'newest']))) }}" class="blf-sort-btn {{ $activeSort === 'newest' ? 'active' : '' }}">
                        {{ __('Latest') }}
                    </a>
                    <a href="{{ route('public.items.index', array_filter(array_merge($filters, ['sort' => 'date_desc']))) }}" class="blf-sort-btn {{ $activeSort === 'date_desc' ? 'active' : '' }}">
                        {{ __('Incident Date') }}
                    </a>
                    <a href="{{ route('public.items.index', array_filter(array_merge($filters, ['sort' => 'oldest']))) }}" class="blf-sort-btn {{ $activeSort === 'oldest' ? 'active' : '' }}">
                        {{ __('Oldest') }}
                    </a>
                    <a href="{{ route('public.items.index', array_filter(array_merge($filters, ['reward_only' => $activeRewardOnly ? null : '1']))) }}" class="blf-sort-btn {{ $activeRewardOnly ? 'active' : '' }}">
                        <i class="bi bi-gift me-1" aria-hidden="true"></i>{{ __('With Reward') }}
                    </a>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="small text-secondary d-none d-md-inline">
                    @if ($items->total() > 0)
                        {{ __(':from–:to of :total', ['from' => $items->firstItem(), 'to' => $items->lastItem(), 'total' => number_format($items->total())]) }}
                    @else
                        {{ __('0 items') }}
                    @endif
                </span>
                <button type="button" class="btn btn-sm btn-light border text-navy" data-bs-toggle="collapse" data-bs-target="#publicAdvancedFilters" aria-expanded="{{ $activeAdvancedCount > 0 ? 'true' : 'false' }}" aria-controls="publicAdvancedFilters">
                    <i class="bi bi-sliders me-1" aria-hidden="true"></i>{{ __('Filters') }}
                    @if ($activeAdvancedCount > 0)
                        <span class="badge bg-primary ms-1">{{ $activeAdvancedCount }}</span>
                    @endif
                </button>
                @if (collect($filters)->filter()->isNotEmpty())
                    <a href="{{ route('public.items.index') }}" class="btn btn-sm btn-link text-secondary text-decoration-none px-1">{{ __('Reset') }}</a>
                @endif
            </div>
        </div>

        <div class="collapse {{ $activeAdvancedCount > 0 ? 'show' : '' }} mt-2" id="publicAdvancedFilters">
            <div class="bg-white border rounded-3 p-3">
                <div class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label for="filter_category_id" class="form-label small text-secondary mb-1">{{ __('Subcategory / Category') }}</label>
                        <select id="filter_category_id" name="category_id" class="form-select form-select-sm" data-select2-url="{{ route('api.select2.categories') }}" data-placeholder="{{ __('All Categories') }}">
                            <option value=""></option>
                            @if ($selectedCategory)
                                <option value="{{ $selectedCategory->id }}" selected>{{ $selectedCategory->parent ? $selectedCategory->parent->label().' — ' : '' }}{{ $selectedCategory->label() }}</option>
                            @endif
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="filter_location_id" class="form-label small text-secondary mb-1">{{ __('Landmark / Area') }}</label>
                        <select id="filter_location_id" name="location_id" class="form-select form-select-sm" data-select2-url="{{ route('api.select2.locations') }}" data-placeholder="{{ __('All Landmarks & Areas') }}">
                            <option value=""></option>
                            @if ($selectedLocation)
                                <option value="{{ $selectedLocation->id }}" selected>{{ $selectedLocation->name }}</option>
                            @endif
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="filter_public_status" class="form-label small text-secondary mb-1">{{ __('Status') }}</label>
                        <select id="filter_public_status" name="public_status" class="form-select form-select-sm">
                            <option value="">{{ __('All Statuses') }}</option>
                            <option value="lost" @selected(($filters['public_status'] ?? '') === 'lost')>{{ __('Lost') }}</option>
                            <option value="found" @selected(($filters['public_status'] ?? '') === 'found')>{{ __('Found') }}</option>
                            <option value="claim_pending" @selected(($filters['public_status'] ?? '') === 'claim_pending')>{{ __('Claim Pending') }}</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <label for="filter_date_from" class="form-label small text-secondary mb-1">{{ __('From Date') }}</label>
                        <input id="filter_date_from" type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="form-control form-control-sm px-2">
                    </div>
                    <div class="col-6 col-md-2">
                        <label for="filter_date_to" class="form-label small text-secondary mb-1">{{ __('To Date') }}</label>
                        <div class="d-flex gap-1">
                            <input id="filter_date_to" type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="form-control form-control-sm px-2">
                            <button type="submit" class="btn btn-sm btn-primary flex-shrink-0">{{ __('Apply') }}</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    @if ($visualSearchEnabled)
        <div class="collapse mb-3" id="inlineDeepSearchPanel">
            <div class="bg-white border rounded-3 p-3 p-md-4 shadow-sm">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <h2 class="h6 fw-bold text-navy mb-0">{{ __('Search by Photo') }}</h2>
                        <p class="small text-secondary mb-0">{{ __('Upload 1 to 5 photos of your item to scan verified Lost & Found records.') }}</p>
                    </div>
                    <button type="button" class="btn-close small" data-bs-toggle="collapse" data-bs-target="#inlineDeepSearchPanel" aria-label="{{ __('Close') }}"></button>
                </div>

                <form id="inlineVisualSearchForm" method="POST" action="{{ route('public.items.visual_search') }}" data-ajax-url="{{ route('api.smart_search') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <x-dropzone
                            id="inline_deep_photo"
                            name="photos[]"
                            :label="__('Item Photo(s)')"
                            :hint="__('Drag & drop 1 to 5 images (JPG, PNG, WEBP, max 5MB each)')"
                            accept="image/jpeg,image/png,image/webp"
                            :multiple="true"
                            :max-files="5"
                            :required="true"
                            :compact="true"
                        />
                    </div>
                    <div class="row g-2 align-items-end">
                        <div class="col-md-8">
                            <label for="inline_deep_type" class="form-label small text-secondary mb-1">{{ __('Search Scope') }}</label>
                            <select id="inline_deep_type" name="type" class="form-select form-select-sm">
                                <option value="" @selected($activeType === '')>{{ __('All Verified Lost & Found Items') }}</option>
                                <option value="found" @selected($activeType === 'found')>{{ __('Verified Found Items Only') }}</option>
                                <option value="lost" @selected($activeType === 'lost')>{{ __('Verified Lost Items Only') }}</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" id="inlineDeepSubmitBtn" class="btn btn-sm btn-primary w-100" style="min-height: 2.25rem;">
                                <i class="bi bi-search me-1" aria-hidden="true"></i>{{ __('Scan & Search') }}
                            </button>
                        </div>
                    </div>
                </form>

                <div id="inlineDeepResultsWrap" class="d-none mt-4 pt-3 border-top">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div id="inlineDeepStatus" class="small fw-semibold text-navy"></div>
                        <button type="button" id="inlineDeepClearBtn" class="btn btn-sm btn-light border">{{ __('Clear Photo Results') }}</button>
                    </div>
                    <div id="inlineDeepResultsGrid" class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-xl-5 g-2 g-md-3"></div>
                </div>
            </div>
        </div>
    @endif

    @if ($items->isEmpty())
        <div class="blf-panel-card">
            <x-empty-state icon="bi-search" :title="__('No matching public items found')" :message="__('Try adjusting your search keywords or clearing filters.')">
                <a href="{{ route('public.items.index') }}" class="btn btn-sm btn-outline-primary">{{ __('Clear Filters') }}</a>
            </x-empty-state>
        </div>
    @else
        <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-xl-5 g-2 g-md-3">
            @foreach ($items as $item)
                @php
                    $coverImage = $item->publicCoverImage();
                    $statusLabel = $item->publicStatusLabel();
                    $statusTone = match ($statusLabel) {
                        'Claimed' => 'bg-success text-white',
                        'Claim Pending' => 'bg-warning text-dark',
                        default => 'bg-white text-navy border',
                    };
                @endphp
                <div class="col">
                    <a href="{{ route('public.items.show', $item->reference_no) }}" class="blf-shop-card">
                        <div class="blf-shop-thumb">
                            @if ($coverImage)
                                <img src="{{ route('public.items.image', [$item->reference_no, $coverImage]) }}" alt="{{ $item->item_name }}" loading="lazy">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-secondary">
                                    <i class="bi bi-image fs-2 opacity-50" aria-hidden="true"></i>
                                </div>
                            @endif
                            <span class="position-absolute top-0 start-0 m-2 badge {{ $item->type->value === 'found' ? 'text-bg-primary' : 'text-bg-dark' }}" style="font-size: 0.65rem;">
                                {{ __($item->type->label()) }}
                            </span>
                            @if ($item->reward_offered)
                                <span class="position-absolute top-0 end-0 m-2 badge bg-warning text-dark" style="font-size: 0.64rem;">
                                    <i class="bi bi-gift-fill me-1" aria-hidden="true"></i>{{ __('Reward') }}
                                </span>
                            @endif
                            <span class="position-absolute bottom-0 start-0 m-2 badge {{ $statusTone }}" style="font-size: 0.65rem;">
                                {{ __($statusLabel) }}
                            </span>
                        </div>

                        <div class="p-2 d-flex flex-column flex-grow-1">
                            <div class="blf-shop-title mb-1">{{ $item->translated('item_name') }}</div>

                            @if ($item->reward_offered)
                                <div class="mb-1">
                                    <span class="blf-reward-tag text-truncate">
                                        <i class="bi bi-gift-fill flex-shrink-0" aria-hidden="true"></i>
                                        <span class="text-truncate">{{ $item->reward_details ? Illuminate\Support\Str::limit($item->reward_details, 26) : __('Owner Reward') }}</span>
                                    </span>
                                </div>
                            @else
                                <div class="blf-shop-meta text-truncate mb-1">
                                    {{ $item->category?->label() }}@if ($item->color) · {{ $item->color }}@endif
                                </div>
                            @endif

                            <div class="mt-auto pt-1 border-top d-flex align-items-center justify-content-between gap-1 blf-shop-meta">
                                <span class="text-truncate">
                                    <i class="bi bi-geo-alt me-1" aria-hidden="true"></i>{{ $item->location?->name ?? Illuminate\Support\Str::limit((string) ($item->location_details ? $item->translated('location_details') : 'Boracay'), 18) }}
                                </span>
                                <span class="flex-shrink-0">{{ $item->occurred_date?->format('M d') }}</span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

        @if ($items->hasPages())
            <div class="mt-4">{{ $items->links() }}</div>
        @endif
    @endif
@endsection

@pushOnce('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('inlineVisualSearchForm');
    if (!form) return;

    const photoInput = document.getElementById('inline_deep_photo');
    const typeSelect = document.getElementById('inline_deep_type');
    const submitBtn = document.getElementById('inlineDeepSubmitBtn');
    const resultsWrap = document.getElementById('inlineDeepResultsWrap');
    const statusEl = document.getElementById('inlineDeepStatus');
    const gridEl = document.getElementById('inlineDeepResultsGrid');
    const clearBtn = document.getElementById('inlineDeepClearBtn');

    clearBtn?.addEventListener('click', () => {
        resultsWrap?.classList.add('d-none');
        if (gridEl) gridEl.innerHTML = '';
        if (statusEl) statusEl.textContent = '';
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!photoInput?.files || photoInput.files.length === 0) return;

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Scanning...';
        resultsWrap?.classList.remove('d-none');
        if (statusEl) statusEl.textContent = '';

        const scan = window.BLFScanner
            ? window.BLFScanner.startPhotoScan(gridEl, photoInput.files, { minDuration: 1550 })
            : null;

        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const fd = new FormData();
        Array.from(photoInput.files).forEach((f) => fd.append('photos[]', f));
        if (typeSelect?.value) fd.append('type', typeSelect.value);

        try {
            const response = await fetch(form.dataset.ajaxUrl, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
                body: fd,
            });
            const data = await response.json();
            if (scan) await scan.finish();

            const items = data.items || [];
            if (data.error) {
                if (statusEl) statusEl.textContent = data.error;
                if (gridEl) gridEl.innerHTML = '';
                return;
            }

            if (items.length === 0) {
                if (statusEl) statusEl.textContent = 'No visually similar verified items found.';
                if (gridEl) gridEl.innerHTML = '';
                return;
            }

            if (statusEl) statusEl.textContent = `${items.length} visually similar item(s) found — ranked by similarity`;
            const warnings = form.querySelector('[data-dropzone-root]')?.blfQualityWarnings || [];
            const warningHtml = warnings.length > 0
                ? `<div class="col-12"><div class="alert alert-warning d-flex align-items-start gap-2 mb-1 py-2 px-3 small"><i class="bi bi-exclamation-triangle-fill text-warning-emphasis flex-shrink-0 mt-1"></i><div><strong>Low Image Quality Notice:</strong> Uploaded photo appears blurry, too dark, overexposed, or unclear. Predicted matches below may be less accurate.</div></div></div>`
                : '';

            gridEl.innerHTML = warningHtml + items.map((item, idx) => {
                const hasScore = item.score !== null && item.score !== undefined;
                const tier = hasScore && window.BLFScanner ? window.BLFScanner.scoreTier(item.score) : null;
                const actionUrl = item.action_url || item.claim_url || '';
                const actionLabel = item.action_label || (item.claim_url ? 'Claim' : '');

                return `
                <div class="col blf-match-card-enter" style="animation-delay: ${Math.min(idx * 50, 350)}ms;">
                    <div class="blf-shop-card">
                        <a href="${item.url}" class="blf-shop-thumb d-block text-decoration-none">
                            ${item.image_url ? `<img src="${item.image_url}" alt="${item.item_name}" loading="lazy">` : '<div class="w-100 h-100 d-flex align-items-center justify-content-center text-secondary"><i class="bi bi-image fs-2 opacity-50"></i></div>'}
                            <span class="position-absolute top-0 start-0 m-2 badge bg-white text-navy border" style="font-size: 0.65rem;">${item.status_label}</span>
                            ${hasScore ? `<span class="position-absolute top-0 end-0 m-2 badge bg-primary" style="font-size: 0.65rem;"><span data-count-to="${item.score}">0%</span></span>` : ''}
                        </a>
                        <div class="p-2 d-flex flex-column flex-grow-1">
                            ${hasScore ? `
                                <div class="mb-1">
                                    <div class="blf-score-bar"><div class="blf-score-bar-fill ${tier.barClass}" data-bar-to="${item.score}"></div></div>
                                </div>
                            ` : ''}
                            <a href="${item.url}" class="blf-shop-title mb-1 text-decoration-none text-reset">${item.item_name}</a>
                            ${item.reward_offered ? `<div class="mb-1"><span class="blf-reward-tag text-truncate"><i class="bi bi-gift-fill flex-shrink-0"></i><span class="text-truncate">${item.reward_details || 'Owner Reward'}</span></span></div>` : `<div class="blf-shop-meta text-truncate mb-1">${[item.type_label, item.category].filter(Boolean).join(' · ')}</div>`}
                            <div class="mt-auto pt-1 border-top d-flex align-items-center justify-content-between gap-1 blf-shop-meta mb-2">
                                <span class="text-truncate">${item.location || 'Boracay'}</span>
                                <span class="flex-shrink-0">${item.occurred_date || ''}</span>
                            </div>
                            <div class="d-flex gap-1">
                                <a href="${item.url}" class="btn btn-sm btn-outline-primary flex-grow-1">View Details</a>
                                ${actionUrl ? `<a href="${actionUrl}" class="btn btn-sm btn-primary flex-grow-1">${actionLabel}</a>` : ''}
                            </div>
                        </div>
                    </div>
                </div>`;
            }).join('');

            window.BLFScanner?.animateMatchCounters(gridEl);
        } catch (_) {
            if (scan) await scan.finish();
            if (statusEl) statusEl.textContent = 'Unable to run photo search right now. Please try again.';
            if (gridEl) gridEl.innerHTML = '';
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-search me-1" aria-hidden="true"></i>Scan & Search';
        }
    });
});
</script>
@endPushOnce
