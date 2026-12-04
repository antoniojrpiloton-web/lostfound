<div class="border rounded-3 bg-light p-3 mb-3">
    <div class="d-flex align-items-center gap-2 mb-1">
        <i class="bi bi-person-vcard text-primary" aria-hidden="true"></i>
        <span class="small fw-semibold text-navy">{{ __('Walk-In Valid ID Verification (Required Before Encoding)') }}</span>
    </div>
    <p class="small text-secondary mb-3">
        {{ __('Inspect a physical government or school ID presented by the :person before saving this report.', ['person' => $presenterLabel]) }}
    </p>
    <div class="row g-3 mb-2">
        <div class="col-md-7">
            <label for="reporter_id_type" class="form-label small fw-medium">{{ __('Presented Valid ID Type') }} <span class="text-danger">*</span></label>
            <select id="reporter_id_type" name="reporter_id_type" class="form-select form-select-sm @error('reporter_id_type') is-invalid @enderror" required>
                <option value="">{{ __('Select ID Type...') }}</option>
                @foreach ($idTypes as $idType)
                    <option value="{{ $idType }}" @selected(old('reporter_id_type') === $idType)>{{ $idType }}</option>
                @endforeach
            </select>
            @error('reporter_id_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-5">
            <label for="reporter_id_last4" class="form-label small fw-medium">{{ __('Last 4 Characters of ID No.') }} <span class="text-danger">*</span></label>
            <input id="reporter_id_last4" name="reporter_id_last4" type="text" maxlength="12" value="{{ old('reporter_id_last4') }}" class="form-control form-control-sm @error('reporter_id_last4') is-invalid @enderror" placeholder="{{ __('e.g. 4821') }}" required>
            <div class="form-text">{{ __('Only the last 4 characters are stored for privacy.') }}</div>
            @error('reporter_id_last4') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
    <div class="form-check">
        <input id="reporter_id_verified" name="reporter_id_verified" type="checkbox" value="1" class="form-check-input @error('reporter_id_verified') is-invalid @enderror" @checked(old('reporter_id_verified')) required>
        <label for="reporter_id_verified" class="form-check-label small fw-medium text-navy">
            {{ __('I confirm that I personally inspected the presenter\'s physical Valid ID before recording this report.') }} <span class="text-danger">*</span>
        </label>
        @error('reporter_id_verified') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
    </div>
</div>
