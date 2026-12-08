@extends('layouts.public')

@section('title', $itemNameTranslation['text'] ?? $report->item_name)

@push('meta')
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ strtoupper($report->type->value) }}: {{ $report->item_name }} ({{ $report->reference_no }})">
    <meta property="og:description" content="{{ Illuminate\Support\Str::limit($report->description, 160) }}">
    <meta property="og:url" content="{{ route('public.items.show', $report->reference_no) }}">
    <meta property="og:image" content="{{ route('public.items.fb_poster', $report->reference_no) }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="1200">
    <meta name="twitter:card" content="summary_large_image">
@endpush

@section('content')
    @php
        $primaryImage = $publicImages->firstWhere('is_primary', true) ?? $publicImages->first();
        $primaryUrl = $primaryImage ? route('public.items.image', [$report->reference_no, $primaryImage]) : null;
        $canClaimFound = $report->isClaimable();
        $handlingOrgName = $report->custodyOrganization?->name ?? $report->handlingOrganization?->name ?? __('Boracay Lost and Found Desk');
    @endphp

    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">{{ __('Home') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('public.items.index') }}" class="text-decoration-none">{{ __('Browse Items') }}</a></li>
            @if ($report->category)
                <li class="breadcrumb-item">
                    <a href="{{ route('public.items.index', ['category_id' => $report->category_id]) }}" class="text-decoration-none">{{ $report->category->label() }}</a>
                </li>
            @endif
            <li class="breadcrumb-item active text-truncate" aria-current="page">{{ $report->reference_no }}</li>
        </ol>
    </nav>

    <div class="bg-white border rounded-3 shadow-sm p-3 p-md-4 mb-3">
        <div class="row g-4">
            <div class="col-lg-5">
                @if ($primaryUrl)
                    <a
                        href="#publicImageLightbox"
                        id="pdpMainPreviewLink"
                        data-bs-toggle="modal"
                        data-preview-src="{{ $primaryUrl }}"
                        class="blf-pdp-main d-block"
                    >
                        <img id="pdpMainImage" src="{{ $primaryUrl }}" alt="{{ $report->item_name }}">
                        <span class="position-absolute bottom-0 end-0 m-2 badge bg-dark bg-opacity-75 text-white fw-normal" style="font-size: 0.72rem;">
                            <i class="bi bi-arrows-fullscreen me-1" aria-hidden="true"></i>{{ __('Zoom') }}
                        </span>
                    </a>

                    @if ($publicImages->count() > 1)
                        <div class="blf-pdp-thumbs">
                            @foreach ($publicImages as $idx => $image)
                                @php $thumbUrl = route('public.items.image', [$report->reference_no, $image]); @endphp
                                <button
                                    type="button"
                                    class="blf-pdp-thumb {{ $image->id === $primaryImage->id ? 'active' : '' }}"
                                    data-pdp-thumb="{{ $thumbUrl }}"
                                    aria-label="{{ __('View photo :num', ['num' => $idx + 1]) }}"
                                >
                                    <img src="{{ $thumbUrl }}" alt="{{ $report->item_name }}">
                                </button>
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="blf-pdp-main d-flex flex-column align-items-center justify-content-center text-secondary" style="cursor: default;">
                        <i class="bi bi-image fs-1 opacity-50 mb-2" aria-hidden="true"></i>
                        <span class="small">{{ __('No public photo available') }}</span>
                    </div>
                @endif

                <div class="d-flex align-items-center justify-content-between gap-2 mt-3 pt-3 border-top">
                    <button type="button" class="btn btn-sm btn-light border text-navy" data-bs-toggle="modal" data-bs-target="#publicFbShareModal">
                        <i class="bi bi-facebook text-primary me-1" aria-hidden="true"></i>{{ __('Share Poster') }}
                    </button>
                    <code class="small text-secondary">{{ $report->reference_no }}</code>
                </div>
            </div>

            <div class="col-lg-7 d-flex flex-column">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <x-status-badge status="verified" :label="__('Verified')" />
                    <x-status-badge :status="$report->type" />
                    <x-status-badge :status="$report->item_status" :label="$report->publicStatusLabel()" />
                </div>

                <h1 class="h3 text-navy fw-bold mb-2" style="letter-spacing: -0.02em;">
                    {{ $itemNameTranslation['text'] ?? $report->item_name }}
                </h1>

                <div class="d-flex flex-wrap align-items-center gap-3 small text-secondary mb-3">
                    <span><i class="bi bi-calendar3 me-1" aria-hidden="true"></i>{{ $report->occurred_date?->format('F d, Y') }}</span>
                    <span><i class="bi bi-geo-alt me-1" aria-hidden="true"></i>{{ implode(', ', array_filter([$report->location?->name, $locationDetailsTranslation['text'] ?? $report->location_details])) ?: __('Boracay Island') }}</span>
                </div>

                @if ($report->reward_offered)
                    <div class="blf-reward-banner mb-3 d-flex align-items-start gap-2">
                        <i class="bi bi-gift-fill text-warning-emphasis fs-5 flex-shrink-0" aria-hidden="true"></i>
                        <div>
                            <div class="small fw-bold text-warning-emphasis">{{ __('Owner Reward Offered') }}</div>
                            <div class="small text-dark">{{ $report->reward_details ?: __('Reward offered by owner upon verified return.') }}</div>
                        </div>
                    </div>
                @endif

                <div class="blf-pdp-highlight mb-3">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                        <div class="small fw-semibold text-navy">
                            <i class="bi bi-building me-1 text-primary" aria-hidden="true"></i>{{ $handlingOrgName }}
                        </div>
                        @if ($report->type === App\Enums\ReportType::Found && ($custodyStage = $report->effectiveCustodyStage()))
                            <span class="badge {{ $custodyStage->badgeClass() }}">{{ $custodyStage->label() }}</span>
                        @endif
                    </div>

                    @if ($report->type === App\Enums\ReportType::Found && isset($custodyStage))
                        <div class="small text-secondary mb-2" style="font-size: 0.8rem;">
                            @if ($custodyStage === App\Enums\CustodyStage::AtBooth)
                                {{ __('Currently at :booth. Unclaimed items are brought back to the Police Station at the end of the shift.', ['booth' => $report->booth_location ?: __('the beach Police Booth / Tent')]) }}
                            @elseif ($custodyStage === App\Enums\CustodyStage::AtStation)
                                {{ __('Safekept at the Police Station. Items remain at the station unless an approved owner arranges a next-day Police Booth handoff.') }}
                            @elseif ($custodyStage === App\Enums\CustodyStage::ScheduledForBooth)
                                {{ __('Scheduled for next-day Police Booth handoff at :booth.', ['booth' => $report->booth_location ?: __('designated beach booth')]) }}
                            @elseif ($custodyStage === App\Enums\CustodyStage::WithFinder)
                                {{ __('Currently held by the finder. Once matched, police will coordinate a supervised return at the Police Booth.') }}
                            @endif
                        </div>
                    @endif

                    <div class="row g-2 pt-2 border-top small">
                        <div class="col-6 col-sm-4">
                            <div class="text-secondary" style="font-size: 0.72rem;">{{ __('Category') }}</div>
                            <div class="fw-medium text-navy">{{ $report->category?->label() ?: '—' }}</div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <div class="text-secondary" style="font-size: 0.72rem;">{{ __('Brand / Model') }}</div>
                            <div class="fw-medium text-navy">{{ implode(' ', array_filter([$report->brand, $report->model])) ?: '—' }}</div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <div class="text-secondary" style="font-size: 0.72rem;">{{ __('Color') }}</div>
                            <div class="fw-medium text-navy">{{ $report->color ?: '—' }}</div>
                        </div>
                    </div>
                </div>

                @if ($canClaimFound && auth()->check() && auth()->user()->cannot('create', App\Models\Claim::class))
                    <div class="d-flex align-items-start gap-2 px-3 py-2 rounded-2 bg-light border small text-secondary mb-2">
                        <i class="bi bi-info-circle text-primary flex-shrink-0" aria-hidden="true"></i>
                        <span>
                            {{ auth()->user()->isInstitutionalUser()
                                ? __('Staff and admin accounts cannot submit ownership claims. Switch to a public user account to claim this item.')
                                : __('Your current account does not have permission to submit ownership claims.') }}
                        </span>
                    </div>
                @endif

                <div class="d-flex flex-wrap gap-2 mt-auto pt-2">
                    @if ($canClaimFound)
                        @auth
                            @can('create', App\Models\Claim::class)
                                <a href="{{ route('claims.create', $report->reference_no) }}" class="btn btn-primary px-4 py-2 fw-medium flex-grow-1 flex-sm-grow-0">
                                    <i class="bi bi-patch-check me-1" aria-hidden="true"></i>{{ __('Claim This Found Item') }}
                                </a>
                            @endcan
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary px-4 py-2 fw-medium flex-grow-1 flex-sm-grow-0">
                                <i class="bi bi-google me-1" aria-hidden="true"></i>{{ __('Sign In to Claim This Item') }}
                            </a>
                        @endauth
                    @elseif ($report->type === App\Enums\ReportType::Lost && $report->item_status === App\Enums\ItemStatus::Open)
                        <a href="{{ route('reports.found.create') }}" class="btn btn-primary px-4 py-2 fw-medium flex-grow-1 flex-sm-grow-0">
                            <i class="bi bi-hand-index-thumb me-1" aria-hidden="true"></i>{{ __('I Found This Item') }}
                        </a>
                    @endif
                    <a href="{{ route('public.items.index') }}" class="btn btn-light bg-white border text-navy px-3 py-2">
                        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>{{ __('Back to Listings') }}
                    </a>
                </div>

                <div class="mt-3 pt-2 border-top blf-pdp-trust">
                    <span><i class="bi bi-patch-check-fill text-primary me-1" aria-hidden="true"></i>{{ __('Station Verified') }}</span>
                    <span><i class="bi bi-shield-check text-success me-1" aria-hidden="true"></i>{{ __('RA 10173 Privacy Protected') }}</span>
                    <span><i class="bi bi-building-check text-secondary me-1" aria-hidden="true"></i>{{ __('Guided Handover') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white border rounded-3 shadow-sm p-3 p-md-4 mb-3">
        <h2 class="h6 fw-bold text-navy border-bottom pb-2 mb-3">{{ __('Item Specifications & Description') }}</h2>
        <div class="row g-3 small mb-3">
            <div class="col-md-6">
                <dl class="row mb-0">
                    <dt class="col-5 text-secondary fw-normal">{{ __('Reference No.') }}</dt>
                    <dd class="col-7"><code>{{ $report->reference_no }}</code></dd>
                    <dt class="col-5 text-secondary fw-normal">{{ __('Category') }}</dt>
                    <dd class="col-7">{{ $report->category?->label() }}</dd>
                    <dt class="col-5 text-secondary fw-normal">{{ __('Brand / Model / Color') }}</dt>
                    <dd class="col-7">{{ implode(' · ', array_filter([$report->brand, $report->model, $report->color])) ?: '—' }}</dd>
                </dl>
            </div>
            <div class="col-md-6">
                <dl class="row mb-0">
                    <dt class="col-5 text-secondary fw-normal">{{ __('Date') }}</dt>
                    <dd class="col-7">{{ $report->occurred_date?->format('F d, Y') }}</dd>
                    <dt class="col-5 text-secondary fw-normal">{{ __('Location / Area') }}</dt>
                    <dd class="col-7">{{ implode(', ', array_filter([$report->location?->name, $locationDetailsTranslation['text'] ?? $report->location_details])) ?: '—' }}</dd>
                    <dt class="col-5 text-secondary fw-normal">{{ __('Handling Station') }}</dt>
                    <dd class="col-7">{{ $handlingOrgName }}</dd>
                </dl>
            </div>
        </div>

        <div class="pt-3 border-top small">
            <div class="text-secondary mb-1">{{ __('Description') }}</div>
            <div class="text-navy">{{ $descriptionTranslation['text'] ?? $report->description }}</div>
            @if (! empty($descriptionTranslation['translated']))
                <div class="mt-2 p-2 rounded bg-light border small text-secondary">
                    <span class="badge bg-info-subtle text-info-emphasis me-1">{{ __('Auto-translated') }}</span>
                    <span class="fw-medium">{{ __('Original:') }}</span> {{ $report->description }}
                </div>
            @endif
        </div>
    </div>

    @if ($similarItems->isNotEmpty())
        <div class="mb-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <h2 class="h6 fw-bold text-navy mb-0">{{ __('Related Verified Listings') }}</h2>
                <a href="{{ route('public.items.index', ['category_id' => $report->category_id]) }}" class="small text-decoration-none fw-medium">
                    {{ __('See more') }} <i class="bi bi-chevron-right" aria-hidden="true"></i>
                </a>
            </div>
            <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-xl-5 g-2 g-md-3">
                @foreach ($similarItems as $sim)
                    @php
                        $simThumb = $sim->publicCoverImage();
                        $simStatus = $sim->publicStatusLabel();
                    @endphp
                    <div class="col">
                        <a href="{{ route('public.items.show', $sim->reference_no) }}" class="blf-shop-card">
                            <div class="blf-shop-thumb">
                                @if ($simThumb)
                                    <img src="{{ route('public.items.image', [$sim->reference_no, $simThumb]) }}" alt="{{ $sim->item_name }}" loading="lazy">
                                @else
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center text-secondary">
                                        <i class="bi bi-image fs-2 opacity-50" aria-hidden="true"></i>
                                    </div>
                                @endif
                                <span class="position-absolute top-0 start-0 m-2 badge {{ $sim->type->value === 'found' ? 'text-bg-primary' : 'text-bg-dark' }}" style="font-size: 0.65rem;">
                                    {{ __($sim->type->label()) }}
                                </span>
                                @if ($sim->reward_offered)
                                    <span class="position-absolute top-0 end-0 m-2 badge bg-warning text-dark" style="font-size: 0.64rem;">
                                        <i class="bi bi-gift-fill me-1" aria-hidden="true"></i>{{ __('Reward') }}
                                    </span>
                                @endif
                                <span class="position-absolute bottom-0 start-0 m-2 badge bg-white text-navy border" style="font-size: 0.65rem;">
                                    {{ __($simStatus) }}
                                </span>
                            </div>
                            <div class="p-2 d-flex flex-column flex-grow-1">
                                <div class="blf-shop-title mb-1">{{ $sim->translated('item_name') }}</div>
                                @if ($sim->reward_offered)
                                    <div class="mb-1">
                                        <span class="blf-reward-tag text-truncate">
                                            <i class="bi bi-gift-fill flex-shrink-0" aria-hidden="true"></i>
                                            <span class="text-truncate">{{ $sim->reward_details ? Illuminate\Support\Str::limit($sim->reward_details, 26) : __('Owner Reward') }}</span>
                                        </span>
                                    </div>
                                @endif
                                <div class="mt-auto pt-1 border-top d-flex align-items-center justify-content-between gap-1 blf-shop-meta">
                                    <span class="text-truncate">{{ $sim->location?->name ?: ($sim->location_details ?: 'Boracay') }}</span>
                                    <span class="flex-shrink-0">{{ $sim->occurred_date?->format('M d') }}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="modal fade" id="publicFbShareModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg overflow-hidden">
                <div class="modal-header py-2 px-3">
                    <h2 class="modal-title h6 text-navy mb-0">
                        <i class="bi bi-facebook text-primary me-1" aria-hidden="true"></i>{{ __('Share on Facebook') }}
                    </h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <div class="modal-body p-3">
                    <div class="row g-3 align-items-start">
                        <div class="col-md-6 text-center">
                            <div class="border rounded-3 overflow-hidden bg-light mb-2">
                                <img
                                    src="{{ route('public.items.fb_poster', $report->reference_no) }}"
                                    alt="{{ __('Facebook Poster for :ref', ['ref' => $report->reference_no]) }}"
                                    class="img-fluid w-100"
                                    loading="lazy"
                                >
                            </div>
                            <a href="{{ route('public.items.fb_poster', [$report->reference_no, 'download' => 1]) }}" class="btn btn-sm btn-primary w-100">
                                <i class="bi bi-download me-1" aria-hidden="true"></i>{{ __('Download FB Poster (PNG)') }}
                            </a>
                        </div>
                        <div class="col-md-6">
                            <label for="publicFbCaption" class="form-label small fw-semibold text-navy">{{ __('Ready-to-Post Caption') }}</label>
                            <textarea id="publicFbCaption" rows="10" class="form-control form-control-sm mb-2" readonly>{{ $fbCaption }}</textarea>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" id="copyPublicFbCaptionBtn" class="btn btn-sm btn-outline-primary flex-grow-1">
                                    <i class="bi bi-clipboard me-1" aria-hidden="true"></i>{{ __('Copy Caption') }}
                                </button>
                                <a
                                    href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($fbShareUrl) }}&quote={{ urlencode($fbCaption) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="btn btn-sm btn-primary flex-grow-1"
                                >
                                    <i class="bi bi-facebook me-1" aria-hidden="true"></i>{{ __('Open Facebook') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="publicImageLightbox" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg overflow-hidden">
                <div class="modal-header py-2 px-3">
                    <h2 class="modal-title h6 text-navy mb-0">{{ $report->item_name }}</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <div class="modal-body p-2 text-center bg-dark">
                    <img id="publicImageLightboxImg" src="" alt="{{ $report->item_name }}" class="img-fluid rounded" style="max-height: 75vh;">
                </div>
            </div>
        </div>
    </div>
@endsection

@pushOnce('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const mainImg = document.getElementById('pdpMainImage');
    const mainLink = document.getElementById('pdpMainPreviewLink');
    const thumbs = document.querySelectorAll('[data-pdp-thumb]');
    thumbs.forEach((btn) => {
        const activate = () => {
            const src = btn.getAttribute('data-pdp-thumb');
            if (!src) return;
            if (mainImg) mainImg.src = src;
            if (mainLink) mainLink.setAttribute('data-preview-src', src);
            thumbs.forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
        };
        btn.addEventListener('click', activate);
        btn.addEventListener('mouseenter', activate);
    });

    const modal = document.getElementById('publicImageLightbox');
    const img = document.getElementById('publicImageLightboxImg');
    modal?.addEventListener('show.bs.modal', (event) => {
        const src = event.relatedTarget?.getAttribute('data-preview-src');
        if (src && img) img.src = src;
    });

    const copyBtn = document.getElementById('copyPublicFbCaptionBtn');
    const captionEl = document.getElementById('publicFbCaption');
    copyBtn?.addEventListener('click', async () => {
        if (!captionEl) return;
        try {
            await navigator.clipboard.writeText(captionEl.value);
            copyBtn.innerHTML = '<i class="bi bi-check2 me-1"></i>Copied!';
            setTimeout(() => {
                copyBtn.innerHTML = '<i class="bi bi-clipboard me-1"></i>Copy Caption';
            }, 1800);
        } catch (_) {
            captionEl.select();
            document.execCommand('copy');
        }
    });
});
</script>
@endPushOnce
