@php
    $cleanDigits = preg_replace('/[^0-9+]/', '', (string) ($phone ?? ''));
    $waDigits = ltrim($cleanDigits, '+');
    if (str_starts_with($waDigits, '09') && strlen($waDigits) === 11) {
        $waDigits = '63'.substr($waDigits, 1);
    }
    $prefList = collect($preferences ?? [])
        ->filter(fn ($enabled) => (bool) $enabled)
        ->keys()
        ->map(fn ($key) => match ($key) {
            'in_app' => __('In-App'),
            'email' => __('Email'),
            'phone' => __('Phone / SMS'),
            default => ucfirst(str_replace('_', ' ', (string) $key)),
        })
        ->values()
        ->all();
    $copyBtnId = 'copyOwnerPhone_'.substr(md5((string) ($title ?? '').($phone ?? '')), 0, 8);
@endphp

<div class="blf-panel-card p-3 mb-3">
    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
        <h2 class="h6 text-navy mb-0">{{ $title ?? __('Owner Direct Contact') }}</h2>
        @if (! empty($phone))
            <span class="badge bg-success-subtle text-success border border-success-subtle">{{ __('Phone Available') }}</span>
        @endif
    </div>

    <p class="small text-secondary mb-2">
        {{ __('Contact the owner directly using their number via phone call, SMS, or messaging app — no extra system setup needed.') }}
    </p>

    <div class="p-2 rounded bg-light border small d-grid gap-1">
        @if (! empty($recipientName))
            <div><span class="text-secondary">{{ __('Name:') }}</span> <strong class="text-navy">{{ $recipientName }}</strong></div>
        @endif
        @if (! empty($phone))
            <div class="d-flex align-items-center justify-content-between gap-2">
                <div>
                    <span class="text-secondary">{{ __('Mobile / Phone:') }}</span>
                    <strong class="text-navy user-select-all">{{ $phone }}</strong>
                </div>
                <button
                    type="button"
                    id="{{ $copyBtnId }}"
                    class="btn btn-sm btn-light border py-0 px-2 text-secondary"
                    style="font-size: 0.72rem;"
                    onclick="navigator.clipboard?.writeText(@js($phone)); this.textContent='Copied!'; setTimeout(() => { this.textContent='Copy'; }, 1500);"
                >{{ __('Copy') }}</button>
            </div>
        @else
            <div class="text-secondary fst-italic">{{ __('No mobile / phone number provided.') }}</div>
        @endif
        @if (! empty($altContact))
            <div><span class="text-secondary">{{ __('Viber / WhatsApp / Messenger:') }}</span> <strong class="text-navy user-select-all">{{ $altContact }}</strong></div>
        @endif
        @if (! empty($email))
            <div><span class="text-secondary">{{ __('Email:') }}</span> <span class="text-navy user-select-all">{{ $email }}</span></div>
        @endif
        @if ($prefList !== [])
            <div>
                <span class="text-secondary">{{ __('Preferred:') }}</span>
                @foreach ($prefList as $prefLabel)
                    <span class="badge bg-white text-navy border" style="font-size: 0.68rem;">{{ $prefLabel }}</span>
                @endforeach
            </div>
        @endif

        @if ($cleanDigits !== '')
            <div class="d-flex flex-wrap gap-1 mt-1 pt-2 border-top">
                <a href="tel:{{ $cleanDigits }}" class="btn btn-sm btn-success flex-grow-1" style="font-size: 0.78rem;">
                    <i class="bi bi-telephone me-1" aria-hidden="true"></i>{{ __('Call') }}
                </a>
                <a href="sms:{{ $cleanDigits }}" class="btn btn-sm btn-outline-primary flex-grow-1" style="font-size: 0.78rem;">
                    <i class="bi bi-chat-dots me-1" aria-hidden="true"></i>{{ __('SMS') }}
                </a>
                @if (strlen($waDigits) >= 10)
                    <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary flex-grow-1" style="font-size: 0.78rem;">
                        <i class="bi bi-whatsapp me-1" aria-hidden="true"></i>{{ __('WhatsApp') }}
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>
