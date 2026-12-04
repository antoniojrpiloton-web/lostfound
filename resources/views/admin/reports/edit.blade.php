@extends('layouts.admin')

@section('eyebrow', __('Reports Masterlist'))
@section('title', __('Edit Report :ref', ['ref' => $report->reference_no]))

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => __('Workspace'), 'url' => route('admin.dashboard')],
        ['label' => __('Reports Masterlist'), 'url' => route('admin.reports.index')],
        ['label' => $report->reference_no, 'url' => route('admin.reports.show', $report)],
        ['label' => __('Edit')],
    ]" />
@endsection

@section('actions')
    <a href="{{ route('admin.reports.show', $report) }}" class="btn btn-sm btn-light bg-white border text-navy">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>{{ __('Back to Inspector') }}
    </a>
@endsection

@section('content')
    <div class="blf-panel-card p-4">
        <div class="alert alert-info py-2 px-3 small mb-4 d-flex align-items-center gap-2">
            <i class="bi bi-shield-check fs-5 flex-shrink-0" aria-hidden="true"></i>
            <div>
                {{ __('Every change made to this report is logged in the Audit Trail with previous and updated field values, your account identity, and your stated reason.') }}
            </div>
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

        <form method="POST" action="{{ route('admin.reports.update', $report) }}">
            @csrf
            @method('PUT')

            <div class="row g-3 mb-3">
                <div class="col-md-7">
                    <label for="edit_item_name" class="form-label small fw-medium">{{ __('Item Name') }} <span class="text-danger">*</span></label>
                    <input id="edit_item_name" name="item_name" type="text" value="{{ old('item_name', $report->item_name) }}" class="form-control form-control-sm @error('item_name') is-invalid @enderror" required>
                    @error('item_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-5">
                    <label for="edit_category_id" class="form-label small fw-medium">{{ __('Category') }} <span class="text-danger">*</span></label>
                    <select id="edit_category_id" name="category_id" class="form-select form-select-sm @error('category_id') is-invalid @enderror" data-select2-url="{{ route('api.select2.categories') }}" required>
                        @php
                            $selectedCatId = (int) old('category_id', $report->category_id);
                            $selectedCat = $categories->firstWhere('id', $selectedCatId) ?? $report->category;
                        @endphp
                        @if ($selectedCat)
                            <option value="{{ $selectedCat->id }}" selected>{{ $selectedCat->parent ? $selectedCat->parent->label().' — ' : '' }}{{ $selectedCat->label() }}</option>
                        @endif
                    </select>
                    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label for="edit_brand" class="form-label small fw-medium">{{ __('Brand') }}</label>
                    <input id="edit_brand" name="brand" type="text" value="{{ old('brand', $report->brand) }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-4">
                    <label for="edit_model" class="form-label small fw-medium">{{ __('Model') }}</label>
                    <input id="edit_model" name="model" type="text" value="{{ old('model', $report->model) }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-4">
                    <label for="edit_color" class="form-label small fw-medium">{{ __('Color') }}</label>
                    <input id="edit_color" name="color" type="text" value="{{ old('color', $report->color) }}" class="form-control form-control-sm">
                </div>
            </div>

            <div class="mb-3">
                <label for="edit_description" class="form-label small fw-medium">{{ __('Description') }} <span class="text-danger">*</span></label>
                <textarea id="edit_description" name="description" rows="3" class="form-control form-control-sm @error('description') is-invalid @enderror" required>{{ old('description', $report->description) }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="edit_distinguishing_features" class="form-label small fw-medium">{{ __('Unique Marks / Stickers / Identifiers') }}</label>
                <input id="edit_distinguishing_features" name="distinguishing_features" type="text" value="{{ old('distinguishing_features', $report->distinguishing_features) }}" class="form-control form-control-sm" placeholder="{{ __('e.g. Scratches, engraved initials, sticker, cracked screen corner') }}">
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label for="edit_occurred_date" class="form-label small fw-medium">
                        {{ $report->type === App\Enums\ReportType::Found ? __('Date Found') : __('Date Lost') }} <span class="text-danger">*</span>
                    </label>
                    <input id="edit_occurred_date" name="occurred_date" type="date" max="{{ now()->toDateString() }}" value="{{ old('occurred_date', $report->occurred_date?->toDateString()) }}" class="form-control form-control-sm" required>
                </div>
                <div class="col-md-3">
                    <label for="edit_occurred_time" class="form-label small fw-medium">{{ __('Approximate Time') }}</label>
                    <input id="edit_occurred_time" name="occurred_time" type="time" value="{{ old('occurred_time', $report->occurred_time ? substr((string) $report->occurred_time, 0, 5) : '') }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-6">
                    <label for="edit_location_id" class="form-label small fw-medium">{{ __('Landmark / Beach Area') }}</label>
                    <select id="edit_location_id" name="location_id" class="form-select form-select-sm" data-select2-url="{{ route('api.select2.locations') }}" data-placeholder="{{ __('Search Station 1, D\'Mall, Puka Beach...') }}">
                        <option value=""></option>
                        @php
                            $selectedLocId = (int) old('location_id', $report->location_id);
                            $selectedLoc = $locations->firstWhere('id', $selectedLocId) ?? $report->location;
                        @endphp
                        @if ($selectedLoc)
                            <option value="{{ $selectedLoc->id }}" selected>{{ $selectedLoc->name }}</option>
                        @endif
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label for="edit_location_details" class="form-label small fw-medium">{{ __('Exact Spot / Location Description') }}</label>
                <input id="edit_location_details" name="location_details" type="text" value="{{ old('location_details', $report->location_details) }}" class="form-control form-control-sm" placeholder="{{ __('e.g. Near lifeguard tower, hotel lobby front desk, e-trike waiting shed') }}">
            </div>

            @if ($report->type === App\Enums\ReportType::Found)
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="edit_finder_name" class="form-label small fw-medium">{{ __('Who Turned In the Item (Finder Name)') }}</label>
                        <input id="edit_finder_name" name="finder_name" type="text" value="{{ old('finder_name', $report->finder_name) }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-6">
                        <label for="edit_booth_location" class="form-label small fw-medium">{{ __('Current Police Booth / Tent (If Stored at Booth)') }}</label>
                        <input id="edit_booth_location" name="booth_location" type="text" value="{{ old('booth_location', $report->booth_location) }}" class="form-control form-control-sm" placeholder="{{ __('Leave blank if kept at the main Police Station') }}">
                    </div>
                </div>
            @else
                <div class="row g-3 mb-3 align-items-end">
                    <div class="col-md-4">
                        <div class="form-check">
                            <input id="edit_reward_offered" name="reward_offered" type="checkbox" value="1" class="form-check-input" @checked(old('reward_offered', $report->reward_offered))>
                            <label for="edit_reward_offered" class="form-check-label small fw-medium text-navy">{{ __('Owner offers a reward') }}</label>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <label for="edit_reward_details" class="form-label small fw-medium">{{ __('Reward Amount / Note') }}</label>
                        <input id="edit_reward_details" name="reward_details" type="text" value="{{ old('reward_details', $report->reward_details) }}" class="form-control form-control-sm" placeholder="{{ __('e.g. PHP 2,000 cash reward upon return') }}">
                    </div>
                </div>
            @endif

            <div class="mb-3">
                <label for="edit_remarks" class="form-label small fw-medium">{{ __('Internal Staff Notes (Private — Not Shown Publicly)') }}</label>
                <textarea id="edit_remarks" name="remarks" rows="2" class="form-control form-control-sm" placeholder="{{ __('Optional notes for station officers and desk staff only') }}">{{ old('remarks', $report->remarks) }}</textarea>
            </div>

            @if (auth()->user()?->isPlatformSuperAdmin() || auth()->user()?->hasPermission('report.verify'))
                <div class="form-check small mb-3">
                    <input id="edit_is_confidential" name="is_confidential" type="checkbox" value="1" class="form-check-input" @checked(old('is_confidential', $report->is_confidential))>
                    <label for="edit_is_confidential" class="form-check-label text-navy fw-medium">
                        {{ __('Keep Private / Confidential (hide this item from public browse page)') }}
                    </label>
                </div>
            @endif

            <div class="p-3 rounded-3 bg-light border mb-4">
                <label for="edit_audit_reason" class="form-label small fw-semibold text-navy mb-1">
                    {{ __('Why are you editing this report? (Required for Audit Log)') }} <span class="text-danger">*</span>
                </label>
                <input
                    id="edit_audit_reason"
                    name="audit_reason"
                    type="text"
                    value="{{ old('audit_reason') }}"
                    class="form-control form-control-sm @error('audit_reason') is-invalid @enderror"
                    placeholder="{{ __('e.g. Corrected brand and color after physical station inspection') }}"
                    required
                >
                @error('audit_reason') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.reports.show', $report) }}" class="btn btn-sm btn-light border text-navy">{{ __('Cancel') }}</a>
                <button type="submit" class="btn btn-sm btn-primary px-4">
                    <i class="bi bi-check2-circle me-1" aria-hidden="true"></i>{{ __('Save Changes & Log Audit') }}
                </button>
            </div>
        </form>
    </div>
@endsection
