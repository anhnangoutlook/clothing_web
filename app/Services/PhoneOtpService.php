<?php

namespace App\Services;

use App\Exceptions\PhoneOtpDeliveryException;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PhoneOtpService
{
    private const OTP_LIFETIME_MINUTES = 5;

    private const RESEND_COOLDOWN_SECONDS = 60;

    public function ensureCode(User $user): void
    {
        $phone = $this->phoneNumber($user);

        if (! filled($phone) || Cache::has($this->otpKey($user, $phone))) {
            return;
        }

        $this->createCode($user);
    }

    public function resendCode(User $user): bool
    {
        if ($this->secondsUntilResend($user) > 0) {
            return false;
        }

        return $this->createCode($user);
    }

    public function verifyCode(User $user, string $code): bool
    {
        $phone = $this->phoneNumber($user);
        $key = $this->otpKey($user, $phone);
        $otp = Cache::get($key);

        if (! \is_array($otp) || ! isset($otp['hash']) || ! Hash::check($code, $otp['hash'])) {
            return false;
        }

        $this->clearForPhone($user, $phone);

        return true;
    }

    public function demoCode(User $user): ?string
    {
        if ($this->configuredProvider() !== null) {
            return null;
        }

        $otp = Cache::get($this->otpKey($user, $this->phoneNumber($user)));

        return \is_array($otp) && isset($otp['demo_code']) && \is_string($otp['demo_code'])
            ? $otp['demo_code']
            : null;
    }

    public function secondsUntilResend(User $user): int
    {
        $resendAt = Cache::get($this->cooldownKey($user, $this->phoneNumber($user)));

        return \is_int($resendAt) ? max(0, $resendAt - now()->timestamp) : 0;
    }

    public function clearForPhone(User $user, ?string $phone): void
    {
        if (! filled($phone)) {
            return;
        }

        Cache::forget($this->otpKey($user, $phone));
        Cache::forget($this->cooldownKey($user, $phone));
    }

    private function createCode(User $user): bool
    {
        $phone = $this->phoneNumber($user);

        if (! filled($phone)) {
            return false;
        }

        $resendAt = now()->addSeconds(self::RESEND_COOLDOWN_SECONDS);
        $cooldownKey = $this->cooldownKey($user, $phone);

        if (! Cache::add($cooldownKey, $resendAt->timestamp, $resendAt)) {
            return false;
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = now()->addMinutes(self::OTP_LIFETIME_MINUTES);
        $provider = $this->configuredProvider();

        try {
            if ($provider !== null) {
                $this->sendCode($provider, $phone, $code);
            }
        } catch (PhoneOtpDeliveryException $exception) {
            Cache::forget($cooldownKey);

            throw $exception;
        } catch (ConnectionException|RequestException $exception) {
            Cache::forget($cooldownKey);

            throw new PhoneOtpDeliveryException(
                'Could not send the verification code. Please try again.',
                0,
                $exception,
            );
        }

        Cache::put($this->otpKey($user, $phone), [
            'hash' => Hash::make($code),
            'demo_code' => $provider === null ? $code : null,
        ], $expiresAt);

        if ($provider === null) {
            Log::info('Phone verification OTP generated in demo mode.', [
                'user_id' => $user->getAuthIdentifier(),
                'otp' => $code,
            ]);
        }

        return true;
    }

    private function configuredProvider(): ?string
    {
        $driver = config('services.sms.driver');
        $twilioConfigured = preg_match('/\AAC[0-9a-fA-F]{32}\z/', (string) config('services.twilio.sid')) === 1
            && preg_match('/\A[0-9a-fA-F]{32}\z/', (string) config('services.twilio.token')) === 1
            && preg_match('/\A\+[1-9][0-9]{1,14}\z/', (string) config('services.twilio.from')) === 1;
        $gatewayConfigured = filter_var(config('services.sms_gateway.url'), FILTER_VALIDATE_URL)
            && filled(config('services.sms_gateway.sender'));

        if ($driver === 'twilio') {
            return $twilioConfigured ? 'twilio' : null;
        }

        if ($driver === 'gateway') {
            return $gatewayConfigured ? 'gateway' : null;
        }

        if (filled($driver)) {
            return null;
        }

        return $twilioConfigured ? 'twilio' : ($gatewayConfigured ? 'gateway' : null);
    }

    private function sendCode(string $provider, string $phone, string $code): void
    {
        $message = 'Your phone verification code is '.$code.'. It expires in 5 minutes.';

        if ($provider === 'twilio') {
            $sid = (string) config('services.twilio.sid');
            $response = Http::withBasicAuth($sid, (string) config('services.twilio.token'))
                ->asForm()
                ->connectTimeout(3)
                ->timeout(8)
                ->post('https://api.twilio.com/2010-04-01/Accounts/'.rawurlencode($sid).'/Messages.json', [
                    'From' => config('services.twilio.from'),
                    'To' => $phone,
                    'Body' => $message,
                ]);
        } else {
            $request = Http::acceptJson()->connectTimeout(3)->timeout(8);
            $token = config('services.sms_gateway.token');

            if (filled($token)) {
                $request = $request->withToken((string) $token);
            }

            $response = $request->post((string) config('services.sms_gateway.url'), [
                'from' => config('services.sms_gateway.sender'),
                'to' => $phone,
                'message' => $message,
            ]);
        }

        $response->throw();

        if (! $response->successful()) {
            throw new PhoneOtpDeliveryException('Could not send the verification code. Please try again.');
        }
    }

    private function otpKey(User $user, ?string $phone): string
    {
        return 'phone-otp:'.(string) $user->getAuthIdentifier().':'.hash('sha256', (string) $phone);
    }

    private function phoneNumber(User $user): ?string
    {
        $phone = $user->getAttribute('phone');

        return \is_string($phone) ? $phone : null;
    }

    private function cooldownKey(User $user, ?string $phone): string
    {
        return $this->otpKey($user, $phone).':cooldown';
    }
}
