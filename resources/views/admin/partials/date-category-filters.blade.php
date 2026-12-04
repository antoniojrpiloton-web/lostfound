@php
    $showCategoryFilter = $showCategory ?? true;
    $showResetButton = $showReset ?? true;
    $filterCategories = $showCategoryFilter
        ? app(App\Services\MasterData\MasterDataCacheService::class)->categories()
        : collect();
    $selectedCategoryId = (int) request('category_id');
@endphp

@if ($showCategoryFilter)
    <select name="category_id" class="form-select form-select-sm" style="width: auto; max-width: 190px;" aria-label="{{ __('Category') }}">
        <option value="">{{ __('All Categories') }}</option>
        @foreach ($filterCategories->whereNull('parent_id') as $parentCategory)
            <option value="{{ $parentCategory->id }}" @selected($selectedCategoryId === $parentCategory->id)>
                {{ $parentCategory->label() }}
            </option>
            @foreach ($filterCategories->where('parent_id', $parentCategory->id) as $childCategory)
                <option value="{{ $childCategory->id }}" @selected($selectedCategoryId === $childCategory->id)>
                    &nbsp;&nbsp;— {{ $childCategory->label() }}
                </option>
            @endforeach
        @endforeach
    </select>
@endif

<div class="d-inline-flex align-items-center gap-1">
    <input
        type="date"
        name="date_from"
        value="{{ request('date_from') }}"
        class="form-control form-control-sm"
        style="width: auto;"
        aria-label="{{ __('Date from') }}"
        title="{{ __('From date') }}"
    >
    <span class="text-secondary small" aria-hidden="true">–</span>
    <input
        type="date"
        name="date_to"
        value="{{ request('date_to') }}"
        class="form-control form-control-sm"
        style="width: auto;"
        aria-label="{{ __('Date to') }}"
        title="{{ __('To date') }}"
    >
</div>

<button type="submit" class="btn btn-sm btn-outline-primary">{{ __('Filter') }}</button>

@if ($showResetButton)
    <button type="button" class="btn btn-sm btn-light border text-secondary d-none" data-filter-reset>{{ __('Reset') }}</button>
@endif
