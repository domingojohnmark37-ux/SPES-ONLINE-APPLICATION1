<x-guest-layout>
    <section class="password-recovery-content" aria-labelledby="password-recovery-title">
        <a class="password-recovery-brand" href="{{ url('/') }}" aria-label="{{ __('SPES home') }}">
            <img src="{{ asset('images/peso_lallo.jpg') }}" alt="">
            <span><strong>SPES</strong><small>PESO LAL-LO</small></span>
        </a>

        <header class="password-recovery-heading">
            <h1 id="password-recovery-title">{{ __('Confirm Password Change') }}</h1>
            <p>{{ __('Enter the 6-digit code sent to') }} <strong>{{ $email }}</strong>. {{ __('Your password will change after the code is verified.') }}</p>
        </header>

        @if (session('status'))
            <p class="password-recovery-status" data-spes-alert="success" role="status">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('password.verify.submit') }}" class="password-recovery-form">
            @csrf
            <div class="password-recovery-field">
                <x-input-label for="pin" :value="__('6-digit email code')" />
                <input
                    id="pin"
                    class="password-recovery-input password-recovery-pin"
                    name="pin"
                    type="text"
                    inputmode="numeric"
                    autocomplete="one-time-code"
                    pattern="[0-9]{6}"
                    maxlength="6"
                    required
                    autofocus
                    aria-describedby="pin-error"
                >
                @error('pin')
                    <span id="pin-error" class="password-recovery-error" role="alert">{{ $message }}</span>
                @enderror
            </div>
            <button type="submit" class="password-recovery-submit">{{ __('Verify code and change password') }}</button>
        </form>

        <form method="POST" action="{{ route('password.verify.resend') }}" class="password-recovery-resend">
            @csrf
            <button id="resend-code" type="submit" class="password-recovery-submit password-recovery-submit-secondary" @disabled($resendsRemaining === 0 || $resendAvailableAt > now()->timestamp)>
                {{ __('Resend code') }}
            </button>
            <p id="resend-help" class="password-recovery-resend-help" aria-live="polite">
                @if($resendsRemaining === 0)
                    {{ __('No resends remaining.') }}
                @else
                    {{ $resendsRemaining }} {{ $resendsRemaining === 1 ? __('resend remaining.') : __('resends remaining.') }}
                @endif
            </p>
        </form>

        <a class="password-recovery-back" href="{{ route('password.request') }}">
            <x-icon class="fa-solid fa-arrow-left" aria-hidden="true" />
            {{ __('Start over') }}
        </a>
    </section>

    @if($resendsRemaining > 0 && $resendAvailableAt > now()->timestamp)
        <script>
            const resendButton = document.getElementById('resend-code');
            const resendHelp = document.getElementById('resend-help');
            const remainingResends = @json($resendsRemaining);
            const resendAvailableAt = @json($resendAvailableAt);
            const updateResendButton = () => {
                const seconds = Math.max(0, resendAvailableAt - Math.floor(Date.now() / 1000));
                resendButton.disabled = seconds > 0;
                resendHelp.textContent = seconds > 0
                    ? `Please wait ${seconds} seconds before resending. ${remainingResends} resend${remainingResends === 1 ? '' : 's'} remaining.`
                    : `${remainingResends} resend${remainingResends === 1 ? '' : 's'} remaining.`;
                if (seconds > 0) window.setTimeout(updateResendButton, 1000);
            };
            updateResendButton();
        </script>
    @endif
</x-guest-layout>
