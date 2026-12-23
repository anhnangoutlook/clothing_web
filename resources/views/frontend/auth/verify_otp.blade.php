@extends('frontend.layouts.master')

@section('title', __('app.otp.title').' — Fashion')

@section('content')
<style>
    .phone-otp-digits {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 10px;
    }

    .phone-otp-digit:focus {
        border-color: #f97316;
        outline: 3px solid rgba(249, 115, 22, 0.18);
    }

    @media (max-width: 380px) {
        .phone-otp-digits {
            gap: 6px;
        }
    }
</style>

<section class="mx-auto max-w-md px-5 py-20">
    <div class="rounded-3xl bg-slate-50 p-8 text-center sm:p-10">
        <div class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-orange-100 text-2xl text-orange-600">✉</div>
        <h1 class="mt-5 text-3xl font-semibold">{{ __('app.otp.title') }}</h1>
        <p class="mt-3 text-sm leading-6 text-slate-500">{{ __('app.otp.sent_to', ['phone' => $phone]) }}</p>

        @if ($demoOtp)
            <p class="mt-5 inline-flex rounded-full border border-amber-200 bg-amber-50 px-4 py-2 text-sm font-medium text-amber-800">
                {{ __('app.otp.test_mode') }} <span class="ml-1 font-bold tracking-wider">{{ $demoOtp }}</span>
            </p>
        @endif

        <form method="POST" action="{{ route('otp.verify.submit') }}" class="mt-7" data-phone-otp-form>
            @csrf
            <input type="hidden" name="otp" data-otp-value>
            <div class="phone-otp-digits" role="group" aria-label="{{ __('app.otp.verification_code') }}">
                @for ($digit = 0; $digit < 6; $digit++)
                    <input
                        type="text"
                        inputmode="numeric"
                        pattern="[0-9]"
                        maxlength="1"
                        autocomplete="{{ $digit === 0 ? 'one-time-code' : 'off' }}"
                        aria-label="{{ __('app.otp.digit', ['number' => $digit + 1]) }}"
                        class="phone-otp-digit rounded-xl border border-slate-200 bg-white text-center text-2xl font-semibold text-slate-900"
                        style="box-sizing: border-box; width: 100%; height: 58px; border: 1px solid #d1d5db; border-radius: 12px; background: #ffffff; color: #111827; text-align: center; font-size: 24px; font-weight: 600;"
                        data-otp-digit
                    >
                @endfor
            </div>
            <button
                type="submit"
                class="mt-6 w-full rounded-full bg-orange-500 px-5 py-3.5 font-semibold text-white hover:bg-orange-600"
                style="display: block; box-sizing: border-box; width: 100%; margin-top: 24px; border: 0; border-radius: 9999px; background: #f97316; padding: 14px 20px; color: #ffffff; font-size: 16px; font-weight: 700; cursor: pointer;"
            >{{ __('app.otp.verify') }}</button>
        </form>

        <form method="POST" action="{{ route('otp.verify.resend') }}" class="mt-5">
            @csrf
            <button
                type="submit"
                class="text-sm font-semibold text-orange-700 disabled:cursor-not-allowed disabled:text-slate-400"
                data-resend-button
                @disabled($resendAfter > 0)
            >{{ __('app.otp.resend') }}<span data-resend-countdown @if ($resendAfter === 0) hidden @endif> ({{ $resendAfter }}s)</span></button>
        </form>

        <a href="{{ route('profile.information') }}" class="mt-5 inline-block text-sm text-orange-600">{{ __('app.otp.change_phone') }}</a>
    </div>
</section>

<script>
    (() => {
        const form = document.querySelector('[data-phone-otp-form]');
        const digits = Array.from(document.querySelectorAll('[data-otp-digit]'));
        const otpValue = document.querySelector('[data-otp-value]');

        if (!form || digits.length !== 6 || !otpValue) {
            return;
        }

        const syncValue = () => {
            otpValue.value = digits.map((input) => input.value).join('');
        };

        const distributeDigits = (value) => {
            const pastedDigits = value.replace(/\D/g, '').slice(0, digits.length);
            digits.forEach((input, index) => {
                input.value = pastedDigits[index] ?? '';
            });
            syncValue();
            const nextEmptyIndex = digits.findIndex((input) => input.value === '');
            digits[nextEmptyIndex === -1 ? digits.length - 1 : nextEmptyIndex].focus();
        };

        digits.forEach((input, index) => {
            input.addEventListener('input', () => {
                input.value = input.value.replace(/\D/g, '').slice(-1);
                syncValue();
                if (input.value && digits[index + 1]) {
                    digits[index + 1].focus();
                }
            });

            input.addEventListener('keydown', (event) => {
                if (event.key === 'Backspace' && !input.value && digits[index - 1]) {
                    digits[index - 1].focus();
                }
            });

            input.addEventListener('paste', (event) => {
                event.preventDefault();
                distributeDigits(event.clipboardData?.getData('text') ?? '');
            });
        });

        form.addEventListener('submit', (event) => {
            syncValue();
            if (!/^[0-9]{6}$/.test(otpValue.value)) {
                event.preventDefault();
                window.showToast?.({
                    title: @js(__('app.otp.enter_code')),
                    message: @js(__('app.otp.enter_all_digits')),
                    type: 'error',
                });
                digits.find((input) => input.value === '')?.focus();
            }
        });

        digits[0].focus();

        const resendButton = document.querySelector('[data-resend-button]');
        const countdown = document.querySelector('[data-resend-countdown]');
        let secondsRemaining = Number(countdown?.textContent?.replace(/\D/g, '') ?? 0);

        if (resendButton && countdown && secondsRemaining > 0) {
            resendButton.disabled = true;
            const timer = window.setInterval(() => {
                secondsRemaining = Math.max(0, secondsRemaining - 1);
                countdown.textContent = secondsRemaining > 0 ? ` (${secondsRemaining}s)` : '';
                countdown.hidden = secondsRemaining === 0;
                if (secondsRemaining === 0) {
                    resendButton.disabled = false;
                    window.clearInterval(timer);
                }
            }, 1000);
        }
    })();
</script>
@endsection
