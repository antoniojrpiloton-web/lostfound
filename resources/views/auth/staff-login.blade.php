@extends('layouts.public')

@section('title', __('System User Sign In'))

@section('content')
    <div class="blf-auth-wrap">
        <div class="blf-auth-card">
            <div class="p-4 p-sm-5">
                <div class="text-center mb-4">
                    <img src="{{ asset('images/boracay-lf-logo.png') }}" alt="{{ __('Boracay Lost and Found') }}" width="56" height="56" class="mb-3" style="object-fit: contain;">
                    <div class="blf-page-eyebrow mb-1">{{ __('Authorized Personnel') }}</div>
                    <h1 class="h4 text-navy fw-bold mb-1" style="letter-spacing: -0.02em;">{{ __('System User Sign-In') }}</h1>
                    <p class="text-secondary small mb-0">
                        {{ __('For Boracay Police Stations, Assistance Booths, and Platform Administrators.') }}
                    </p>
                </div>

                @if ($errors->has('credentials'))
                    <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                        <i class="bi bi-exclamation-triangle me-1" aria-hidden="true"></i>
                        {{ $errors->first('credentials') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('staff.login.attempt') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="staff_login_email" class="form-label small fw-medium text-navy mb-1">{{ __('Official Email') }}</label>
                        <input id="staff_login_email" name="email" type="email" value="{{ old('email') }}" class="form-control" placeholder="staff@boracay.gov.ph" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="staff_login_password" class="form-label small fw-medium text-navy mb-1">{{ __('Password') }}</label>
                        <div class="input-group">
                            <input id="staff_login_password" name="password" type="password" class="form-control" required>
                            <button type="button" class="btn btn-outline-secondary" id="toggleStaffPassword" aria-label="{{ __('Show password') }}" style="border-color: #cbd5e1;">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-check small mb-4">
                        <input id="staff_login_remember" name="remember" type="checkbox" value="1" class="form-check-input">
                        <label for="staff_login_remember" class="form-check-label text-secondary">{{ __('Keep me signed in') }}</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-medium">
                        {{ __('Sign in with Credentials') }}
                    </button>
                </form>

                <div class="blf-auth-or my-4">
                    <span>{{ __('or') }}</span>
                </div>

                <a href="{{ route('login') }}" class="btn btn-light bg-white border text-navy w-100 py-2 small fw-medium">
                    <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>{{ __('Back to Google Sign-In') }}
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById('toggleStaffPassword');
    const passwordInput = document.getElementById('staff_login_password');
    if (!toggleBtn || !passwordInput) return;

    toggleBtn.addEventListener('click', () => {
        const showing = passwordInput.type === 'text';
        passwordInput.type = showing ? 'password' : 'text';
        const icon = toggleBtn.querySelector('i');
        if (icon) {
            icon.className = showing ? 'bi bi-eye' : 'bi bi-eye-slash';
        }
    });
});
</script>
@endpush
