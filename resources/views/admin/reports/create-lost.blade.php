@extends('layouts.admin')

@section('eyebrow', __('Operations'))
@section('title', __('Register Lost Item (Desk Encoding)'))

@section('breadcrumbs')
    <x-breadcrumbs :items="[['label' => __('Workspace'), 'url' => route('admin.dashboard')], ['label' => __('Reports Masterlist'), 'url' => route('admin.reports.index')], ['label' => __('Register Lost Item')]]" />
@endsection

@section('content')
    <div class="blf-panel-card p-4 mb-3">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
                <span class="blf-status-pill blf-pill-info mb-1">{{ __('Step 1 · Smart Pre-Check') }}</span>
                <h2 class="h6 fw-semibold text-navy mb-0">{{ __('Check Similar Found Items Before Recording') }}</h2>
            </div>
            <button type="button" class="btn btn-sm btn-light border text-secondary" id="skipLostPrecheckBtn">
                {{ __('Skip to Lost Item Form') }}
            </button>
        </div>

        <form id="lostPrecheckForm" data-url="{{ route('admin.lost.precheck') }}" enctype="multipart/form-data">
            <div class="mb-3">
                <x-dropzone
                    id="lost_precheck_photo"
                    name="photos[]"
                    :label="__('Reference Photos (Optional, up to 3)')"
                    :hint="__('Upload a photo of the missing item if available, or search by keyword/category below')"
                    accept="image/jpeg,image/png,image/webp"
                    :multiple="true"
                    :max-files="3"
                    :compact="true"
                />
            </div>
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label for="lost_precheck_keyword" class="form-label small fw-medium">{{ __('Item Keyword') }}</label>
                    <input id="lost_precheck_keyword" name="keyword" type="text" class="form-control form-control-sm" placeholder="{{ __('e.g. Black Leather Wallet, iPhone 15') }}">
                </div>
                <div class="col-md-4">
                    <label for="lost_precheck_category" class="form-label small fw-medium">{{ __('Category (Optional)') }}</label>
                    <select id="lost_precheck_category" name="category_id" class="form-select form-select-sm" data-select2-url="{{ route('api.select2.categories') }}" data-placeholder="{{ __('Any category') }}">
                        <option value=""></option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" id="lostPrecheckSubmitBtn" class="btn btn-sm btn-primary w-100">
                        <i class="bi bi-search me-1" aria-hidden="true"></i>{{ __('Check Found Items') }}
                    </button>
                </div>
            </div>
        </form>

        <div id="lostPrecheckResultBox" class="mt-3 d-none">
            <div class="d-flex flex-wrap align-items-start gap-3 p-3 rounded-3 bg-light border">
                <img id="lostPrecheckPreviewImg" src="" alt="" class="rounded border d-none" style="width: 88px; height: 88px; object-fit: cover;">
                <div class="flex-grow-1">
                    <div id="lostPrecheckStatusBanner" class="mb-2"></div>
                    <div id="lostPrecheckMatchesList"></div>
                    <div class="mt-2">
                        <button type="button" id="proceedLostRecordBtn" class="btn btn-sm btn-success">
                            <i class="bi bi-arrow-down-circle me-1" aria-hidden="true"></i>{{ __('Proceed to Record Lost Item') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="lostRecordCard" class="blf-panel-card p-4 {{ $errors->any() ? '' : 'd-none' }}">
        <div class="mb-3">
            <span class="blf-status-pill blf-pill-primary mb-1">{{ __('Step 2 · Lost Item Details') }}</span>
            <h2 class="h6 fw-semibold text-navy mb-0">{{ __('Encode Walk-In or Desk Lost Item Report') }}</h2>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.lost.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="lost_item_name" class="form-label small fw-medium">{{ __('Item Name') }} <span class="text-danger">*</span></label>
                    <input id="lost_item_name" name="item_name" type="text" value="{{ old('item_name') }}" class="form-control form-control-sm @error('item_name') is-invalid @enderror" placeholder="{{ __('e.g. Black Leather Wallet, iPhone 15 Pro, AirPods Pro') }}" required>
                    @error('item_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="lost_category_id" class="form-label small fw-medium">{{ __('Category') }} <span class="text-danger">*</span></label>
                    <select id="lost_category_id" name="category_id" class="form-select form-select-sm @error('category_id') is-invalid @enderror" data-select2-url="{{ route('api.select2.categories') }}" data-placeholder="{{ __('Search category...') }}" required>
                        <option value=""></option>
                        @if (old('category_id'))
                            @php $oldCat = $categories->firstWhere('id', (int) old('category_id')); @endphp
                            @if ($oldCat)
                                <option value="{{ $oldCat->id }}" selected>{{ $oldCat->parent ? $oldCat->parent->label().' — ' : '' }}{{ $oldCat->label() }}</option>
                            @endif
                        @endif
                    </select>
                    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label for="lost_brand" class="form-label small fw-medium">{{ __('Brand') }}</label>
                    <input id="lost_brand" name="brand" type="text" value="{{ old('brand') }}" class="form-control form-control-sm" placeholder="{{ __('e.g. Apple, Samsung, Seiko, Nike') }}">
                </div>
                <div class="col-md-4">
                    <label for="lost_model" class="form-label small fw-medium">{{ __('Model') }}</label>
                    <input id="lost_model" name="model" type="text" value="{{ old('model') }}" class="form-control form-control-sm" placeholder="{{ __('e.g. iPhone 15 Pro, Hero 12, Bifold') }}">
                </div>
                <div class="col-md-4">
                    <label for="lost_color" class="form-label small fw-medium">{{ __('Color') }}</label>
                    <input id="lost_color" name="color" type="text" value="{{ old('color') }}" class="form-control form-control-sm" placeholder="{{ __('e.g. Matte Black, Silver, Navy Blue') }}">
                </div>
            </div>

            <div class="mb-3">
                <label for="lost_description" class="form-label small fw-medium">{{ __('Description') }} <span class="text-danger">*</span></label>
                <textarea id="lost_description" name="description" rows="3" class="form-control form-control-sm @error('description') is-invalid @enderror" placeholder="{{ __('Describe size, condition, markings, case/strap, or what was inside when lost (min. 10 characters)...') }}" required>{{ old('description') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="lost_distinguishing_features" class="form-label small fw-medium">{{ __('Distinguishing Features / Identifiers (Optional)') }}</label>
                <input id="lost_distinguishing_features" name="distinguishing_features" type="text" value="{{ old('distinguishing_features') }}" class="form-control form-control-sm" placeholder="{{ __('e.g. Engraved initials, sticker, cracked corner, serial snippet') }}">
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label for="lost_occurred_date" class="form-label small fw-medium">{{ __('Date Lost') }} <span class="text-danger">*</span></label>
                    <input id="lost_occurred_date" name="occurred_date" type="date" max="{{ now()->toDateString() }}" value="{{ old('occurred_date', now()->toDateString()) }}" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label for="lost_occurred_time" class="form-label small fw-medium">{{ __('Approx. Time') }}</label>
                    <input id="lost_occurred_time" name="occurred_time" type="time" value="{{ old('occurred_time') }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="lost_location_id" class="form-label small fw-medium">{{ __('Landmark / Area (Optional)') }}</label>
                    <select id="lost_location_id" name="location_id" class="form-select" data-select2-url="{{ route('api.select2.locations') }}" data-placeholder="{{ __('Search Station 1, D\'Mall, etc...') }}">
                        <option value=""></option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="lost_handling_organization_id" class="form-label small fw-medium">{{ __('Handling Station / Booth') }}</label>
                    <select id="lost_handling_organization_id" name="handling_organization_id" class="form-select" data-select2-url="{{ route('api.select2.organizations') }}" data-placeholder="{{ __('Auto-route or select station...') }}">
                        <option value=""></option>
                        @if ($organizations->count() === 1)
                            <option value="{{ $organizations->first()->id }}" selected>{{ $organizations->first()->name }}</option>
                        @endif
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label for="lost_location_details" class="form-label small fw-medium">{{ __('Where Item Was Last Seen (Specific Spot)') }}</label>
                <input id="lost_location_details" name="location_details" type="text" value="{{ old('location_details') }}" class="form-control" placeholder="{{ __('e.g. White Beach Station 2 beachfront café, e-trike stop, jetty terminal...') }}">
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label for="owner_name" class="form-label small fw-medium">{{ __('Owner / Reporter Name (Walk-In)') }}</label>
                    <input id="owner_name" name="owner_name" type="text" value="{{ old('owner_name') }}" class="form-control form-control-sm" placeholder="{{ __('Optional') }}">
                </div>
                <div class="col-md-4">
                    <label for="owner_email" class="form-label small fw-medium">{{ __('Owner Email (Optional)') }}</label>
                    <input id="owner_email" name="owner_email" type="email" value="{{ old('owner_email') }}" class="form-control form-control-sm" placeholder="guest@example.com">
                </div>
                <div class="col-md-4">
                    <label for="lost_contact_phone" class="form-label small fw-medium">{{ __('Contact Number (Encrypted)') }}</label>
                    <input id="lost_contact_phone" name="contact_phone" type="text" value="{{ old('contact_phone') }}" class="form-control form-control-sm" placeholder="+63 9xx xxx xxxx">
                </div>
            </div>

            @include('admin.reports.partials.walkin-id-fields', ['presenterLabel' => __('walk-in reporter / owner'), 'idTypes' => $idTypes])

            <div class="row g-3 mb-3 align-items-end">
                <div class="col-md-4">
                    <div class="form-check">
                        <input id="lost_reward_offered" name="reward_offered" type="checkbox" value="1" class="form-check-input" @checked(old('reward_offered'))>
                        <label for="lost_reward_offered" class="form-check-label small fw-medium text-navy">{{ __('Owner offers reward') }}</label>
                    </div>
                </div>
                <div class="col-md-8">
                    <label for="lost_reward_details" class="form-label small fw-medium">{{ __('Reward Details (Optional)') }}</label>
                    <input id="lost_reward_details" name="reward_details" type="text" value="{{ old('reward_details') }}" class="form-control form-control-sm" placeholder="{{ __('e.g. Cash token upon verified return') }}">
                </div>
            </div>

            <div class="mb-3">
                <x-dropzone
                    id="lost_photos"
                    name="photos[]"
                    :label="__('Reference Photographs (Optional)')"
                    :hint="__('Drag & drop up to 3 reference photos of the item if available (JPG, PNG, or WEBP, max 5MB each)')"
                    accept="image/jpeg,image/png,image/webp"
                    :multiple="true"
                    :max-files="3"
                />
                <div class="form-text small text-primary" id="lostCopiedPhotoHint"></div>
            </div>

            <div class="mb-4">
                <label for="lost_remarks" class="form-label small fw-medium">{{ __('Desk Remarks (Optional)') }}</label>
                <textarea id="lost_remarks" name="remarks" rows="2" class="form-control form-control-sm" placeholder="{{ __('Additional notes recorded by station desk...') }}">{{ old('remarks') }}</textarea>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-sm btn-primary px-4">
                    <i class="bi bi-check2-circle me-1" aria-hidden="true"></i>{{ __('Register Lost Item') }}
                </button>
            </div>
        </form>
    </div>
@endsection

@pushOnce('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('lostPrecheckForm');
    const photoInput = document.getElementById('lost_precheck_photo');
    const keywordInput = document.getElementById('lost_precheck_keyword');
    const categoryInput = document.getElementById('lost_precheck_category');
    const submitBtn = document.getElementById('lostPrecheckSubmitBtn');
    const resultBox = document.getElementById('lostPrecheckResultBox');
    const previewImg = document.getElementById('lostPrecheckPreviewImg');
    const statusBanner = document.getElementById('lostPrecheckStatusBanner');
    const matchesList = document.getElementById('lostPrecheckMatchesList');
    const recordCard = document.getElementById('lostRecordCard');
    const proceedBtn = document.getElementById('proceedLostRecordBtn');
    const skipBtn = document.getElementById('skipLostPrecheckBtn');
    const mainPhotosInput = document.getElementById('lost_photos');
    const itemNameInput = document.getElementById('lost_item_name');
    const copiedHint = document.getElementById('lostCopiedPhotoHint');

    const revealRecordingForm = () => {
        recordCard.classList.remove('d-none');
        if (keywordInput.value && !itemNameInput.value) {
            itemNameInput.value = keywordInput.value;
        }
        if (photoInput.files && photoInput.files.length > 0 && typeof DataTransfer !== 'undefined') {
            const dt = new DataTransfer();
            Array.from(photoInput.files).forEach((f) => dt.items.add(f));
            mainPhotosInput.files = dt.files;
            mainPhotosInput.dispatchEvent(new Event('blf:sync-files'));
            copiedHint.textContent = 'Pre-checked photo(s) attached automatically.';
        }
        recordCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
    };

    skipBtn?.addEventListener('click', revealRecordingForm);
    proceedBtn?.addEventListener('click', revealRecordingForm);

    form?.addEventListener('submit', async (event) => {
        event.preventDefault();
        const hasPhotos = Boolean(photoInput.files && photoInput.files.length > 0);
        const hasKeyword = Boolean(keywordInput.value.trim());
        const hasCategory = Boolean(categoryInput.value);

        if (!hasPhotos && !hasKeyword && !hasCategory) {
            resultBox.classList.remove('d-none');
            statusBanner.innerHTML = '<div class="alert alert-warning py-2 px-3 small mb-0">Upload a photo, enter a keyword, or pick a category first.</div>';
            matchesList.innerHTML = '';
            return;
        }

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Checking...';
        resultBox.classList.remove('d-none');
        statusBanner.innerHTML = '';
        previewImg.classList.add('d-none');

        if (hasPhotos) {
            const reader = new FileReader();
            reader.onload = (e) => {
                previewImg.src = e.target.result;
            };
            reader.readAsDataURL(photoInput.files[0]);
        }

        const scan = hasPhotos && window.BLFScanner
            ? window.BLFScanner.startPhotoScan(matchesList, photoInput.files, { minDuration: 1200 })
            : null;

        try {
            const fd = new FormData(form);
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const res = await fetch(form.dataset.url, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: fd,
            });
            const data = await res.json();
            if (scan) await scan.finish();
            if (hasPhotos) previewImg.classList.remove('d-none');

            if (!res.ok) {
                statusBanner.innerHTML = `<div class="alert alert-danger py-2 px-3 small mb-0">${data.message || 'Unable to check found items.'}</div>`;
                matchesList.innerHTML = '';
                return;
            }

            if (data.image_check?.status === 'rejected') {
                const msg = (data.image_check.messages || ['Photo failed quality check.']).join(' ');
                statusBanner.innerHTML = `<div class="alert alert-danger py-2 px-3 small mb-0">${msg}</div>`;
                matchesList.innerHTML = '';
                return;
            }

            if (data.has_matches) {
                statusBanner.innerHTML = `<div class="alert alert-warning py-2 px-3 small mb-2"><strong>${data.matches.length} matching found item(s) already in custody.</strong> Inspect before logging a new lost report.</div>`;
                matchesList.innerHTML = data.matches.map((m) => `
                    <div class="d-flex justify-content-between align-items-center bg-white border rounded p-2 mb-2 small gap-2">
                        <div class="d-flex align-items-center gap-2 min-w-0">
                            ${m.image_url ? `<img src="${m.image_url}" alt="${m.item_name}" class="rounded border flex-shrink-0" style="width: 52px; height: 52px; object-fit: cover;">` : ''}
                            <div class="min-w-0">
                                <strong class="text-navy">${m.item_name}</strong>
                                <code class="ms-1 text-primary">${m.reference_no}</code>
                                <div class="text-secondary">${[m.category, m.location, m.occurred_date].filter(Boolean).join(' · ')}</div>
                            </div>
                        </div>
                        <a href="${m.url}" target="_blank" class="btn btn-sm btn-outline-primary flex-shrink-0">Inspect</a>
                    </div>
                `).join('');
            } else {
                statusBanner.innerHTML = '<div class="alert alert-success py-2 px-3 small mb-0">No matching found items yet. Proceed to record the lost item below.</div>';
                matchesList.innerHTML = '';
                revealRecordingForm();
            }
        } catch (err) {
            if (scan) await scan.finish();
            statusBanner.innerHTML = '<div class="alert alert-danger py-2 px-3 small mb-0">Network error while checking similar items.</div>';
            matchesList.innerHTML = '';
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-search me-1" aria-hidden="true"></i>Check Found Items';
        }
    });
});
</script>
@endPushOnce
