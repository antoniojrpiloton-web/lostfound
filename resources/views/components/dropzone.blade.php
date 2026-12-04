@props([
    'id',
    'name',
    'label' => null,
    'hint' => null,
    'accept' => 'image/jpeg,image/png,image/webp',
    'multiple' => false,
    'required' => false,
    'compact' => false,
    'maxFiles' => null,
    'validateQuality' => null,
])

@php
    $baseKey = str_replace('[]', '', $name);
    $hasError = $errors->has($baseKey) || $errors->has($baseKey.'.*');
    $shouldValidate = $validateQuality ?? (
        str_contains((string) $accept, 'image/')
        && ! str_contains((string) $accept, 'pdf')
    );
    $yoloEnabled = $shouldValidate && (bool) app(\App\Services\MasterData\MasterDataCacheService::class)->setting('detection.yolo_enabled', false);
@endphp

<div
    class="blf-dropzone-wrapper"
    data-dropzone-root
    @if($maxFiles) data-max-files="{{ $maxFiles }}" @endif
    @if($shouldValidate) data-validate-url="{{ route('api.images.precheck') }}" @endif
    @if($yoloEnabled) data-detect-url="{{ route('api.images.detect') }}" @endif
>
    @if ($label)
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">
            <label for="{{ $id }}" class="form-label small fw-medium mb-0">
                {{ $label }}
                @if ($required)
                    <span class="text-danger">*</span>
                @endif
            </label>
            @if ($yoloEnabled)
                <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 0.74rem;" data-camera-open>
                    <i class="bi bi-camera-video me-1" aria-hidden="true"></i>{{ __('Use Camera') }}
                </button>
            @endif
        </div>
    @elseif ($yoloEnabled)
        <div class="d-flex justify-content-end mb-1">
            <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 0.74rem;" data-camera-open>
                <i class="bi bi-camera-video me-1" aria-hidden="true"></i>{{ __('Use Camera') }}
            </button>
        </div>
    @endif

    <div class="blf-dropzone {{ $compact ? 'is-compact' : '' }} {{ $hasError ? 'border-danger' : '' }}" data-dropzone-area>
        <input
            id="{{ $id }}"
            name="{{ $name }}"
            type="file"
            accept="{{ $accept }}"
            class="blf-dropzone-input"
            data-dropzone-input
            @if ($multiple) multiple @endif
            @if ($required) required @endif
        >
        <div class="blf-dropzone-icon" aria-hidden="true">
            <i class="bi bi-cloud-arrow-up"></i>
        </div>
        <div class="blf-dropzone-title">
            {{ __('Drag & drop files here, or') }} <span class="blf-dropzone-browse">{{ __('browse') }}</span>
        </div>
        @if ($hint)
            <div class="blf-dropzone-hint">{{ $hint }}</div>
        @endif
    </div>

    <div class="blf-dropzone-previews" data-dropzone-previews></div>

    @error($baseKey)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
    @error($baseKey.'.*')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>
