@if (auth()->user()?->hasPermission('export.generate'))
    <a
        href="{{ route('admin.exports.download', array_merge(['dataset' => $dataset, 'format' => 'csv'], request()->query())) }}"
        class="btn btn-sm btn-outline-primary bg-white px-3"
        @if(! empty($filterForm)) data-export-filter="{{ $filterForm }}" @endif
    >
        <i class="bi bi-filetype-csv me-1" aria-hidden="true"></i>{{ __('Export CSV') }}
    </a>
    <a
        href="{{ route('admin.exports.download', array_merge(['dataset' => $dataset, 'format' => 'pdf'], request()->query())) }}"
        target="_blank"
        class="btn btn-sm btn-primary px-3"
        @if(! empty($filterForm)) data-export-filter="{{ $filterForm }}" @endif
    >
        <i class="bi bi-filetype-pdf me-1" aria-hidden="true"></i>{{ __('Export PDF') }}
    </a>
@endif
