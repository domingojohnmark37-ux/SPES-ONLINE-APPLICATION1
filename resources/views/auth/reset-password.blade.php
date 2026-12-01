<x-guest-layout>
    <section class="password-recovery-content" aria-labelledby="password-recovery-title">
        <a class="password-recovery-brand" href="{{ url('/') }}" aria-label="{{ __('SPES home') }}">
            <img src="{{ asset('images/peso_lallo.jpg') }}" alt="">
            <span><strong>SPES</strong><small>PESO LAL-LO</small></span>
        </a>

        <header class="password-recovery-heading">
            <h1 id="password-recovery-title">{{ __('Create New Password') }}</h1>
            <p>{{ __('Choose a strong password for') }} <strong>{{ $email }}</strong>. {{ __('We will email you a 6-digit code to confirm the change.') }}</p>
        </header>

        <x-auth-session-status class="password-recovery-status" :status="session('status')" />

        <form method="POST" action="{{ route('password.store') }}" class="password-recovery-form">
            @csrf

            <x-input-error :messages="$errors->get('email')" class="password-recovery-error" />

            <div class="password-recovery-field">
                <x-input-label for="password" :value="__('New Password')" />
                <x-text-input
                    id="password"
                    class="password-recovery-input"
                    type="password"
                    name="password"
                    required
                    autofocus
                    autocomplete="new-password"
                />
                <x-input-error :messages="$errors->get('password')" class="password-recovery-error" />
            </div>

            <div class="password-recovery-field">
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                <x-text-input
                    id="password_confirmation"
                    class="password-recovery-input"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                />
                <x-input-error :messages="$errors->get('password_confirmation')" class="password-recovery-error" />
            </div>

            <button type="submit" class="password-recovery-submit">
                {{ __('Send confirmation code') }}
            </button>
        </form>

        <a class="password-recovery-back" href="{{ route('password.request') }}">
            <x-icon class="fa-solid fa-arrow-left" aria-hidden="true" />
            {{ __('Use a different email') }}
        </a>
    </section>
</x-guest-layout>
