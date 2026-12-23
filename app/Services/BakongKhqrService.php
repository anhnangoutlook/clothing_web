<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use LogicException;
use UnexpectedValueException;

class BakongKhqrService
{
    public const DAILY_LIMIT = 100;

    public function generateIndividualKhqr(float $amount, string $currency = 'USD', ?string $billNumber = null): array
    {
        if (! is_finite($amount) || $amount <= 0) {
            throw new InvalidArgumentException('The KHQR amount must be greater than zero.');
        }

        $currency = strtoupper($currency);
        if (! in_array($currency, ['USD', 'KHR'], true)) {
            throw new InvalidArgumentException('KHQR only supports USD and KHR.');
        }

        $accountId = trim((string) config('services.bakong.account_id'));
        if ($accountId === '') {
            throw new LogicException('The Bakong account ID must be configured.');
        }
        $merchantName = substr(preg_replace('/[^A-Za-z0-9 ]/', '', (string) config('services.bakong.merchant_name')) ?? '', 0, 25);
        $merchantName = trim($merchantName) ?: 'Fashion';
        $merchantCity = substr(preg_replace('/[^\x20-\x7E]/', '', (string) config('services.bakong.merchant_city')) ?? '', 0, 15);
        $merchantCity = trim($merchantCity) ?: 'Phnom Penh';

        $formattedAmount = $currency === 'KHR'
            ? (string) (int) round($amount)
            : rtrim(rtrim(number_format($amount, 2, '.', ''), '0'), '.');
        if (strlen($formattedAmount) > 13) {
            throw new InvalidArgumentException('The KHQR amount exceeds the EMVCo limit.');
        }
        $creation = (string) (int) (microtime(true) * 1000);
        $expiration = (string) ((int) (microtime(true) * 1000) + (5 * 60 * 1000));
        $timestamp = $this->formatTag('00', $creation).$this->formatTag('01', $expiration);
        $payload = implode('', [
            $this->formatTag('00', '01'),
            $this->formatTag('01', '12'),
            $this->formatTag('29', $this->formatTag('00', $accountId)),
            $this->formatTag('52', '5999'),
            $this->formatTag('53', $currency === 'KHR' ? '116' : '840'),
            $this->formatTag('54', $formattedAmount),
            $this->formatTag('58', 'KH'),
            $this->formatTag('59', $merchantName),
            $this->formatTag('60', $merchantCity),
            $billNumber === null || trim($billNumber) === ''
                ? ''
                : $this->formatTag('62', $this->formatTag('01', substr(trim($billNumber), 0, 25))),
            $this->formatTag('99', $timestamp),
            '6304',
        ]);
        $qr = $payload.$this->crc16Ccitt($payload);

        return [
            'qr' => $qr,
            'md5' => md5($qr),
        ];
    }

    public function checkTransactionByMd5(string $md5): array
    {
        if (! preg_match('/\A[a-f0-9]{32}\z/i', $md5)) {
            throw new InvalidArgumentException('The transaction MD5 is invalid.');
        }

        if ($this->isDailyLimitReached()) {
            return [
                'paid' => false,
                'limit_reached' => true,
                'md5' => $md5,
                'message' => 'KHQR daily limit reached. Please use Bank Transfer.',
                'raw_code' => null,
            ];
        }

        $token = trim((string) config('services.bakong.token'));
        $baseUrl = rtrim((string) config('services.bakong.base_url'), '/');
        if ($token === '' || $baseUrl === '') {
            throw new LogicException('Bakong API credentials must be configured.');
        }

        $response = Http::withToken($token)
            ->acceptJson()
            ->connectTimeout(3)
            ->timeout(5)
            ->post($baseUrl.'/check_transaction_by_md5', ['md5' => $md5]);

        $payload = $response->json();
        $responseBody = $response->body();
        $message = is_array($payload)
            ? ($payload['responseMessage'] ?? $payload['message'] ?? null)
            : null;

        $responseText = strtolower($responseBody.' '.(is_string($message) ? $message : ''));
        $dailyLimitReached = str_contains($responseText, 'daily request limit')
            || str_contains($responseText, 'limit of 100 exceeded')
            || str_contains($responseText, 'rate limit');

        if ($response->status() === 429 || $dailyLimitReached) {
            Cache::put($this->dailyRequestCacheKey(), self::DAILY_LIMIT, now()->endOfDay());

            return [
                'paid' => false,
                'limit_reached' => true,
                'md5' => $md5,
                'message' => is_string($message) && trim($message) !== ''
                    ? $message
                    : (trim($responseBody) !== ''
                        ? trim($responseBody)
                        : 'KHQR daily limit reached. Please use Bank Transfer.'),
                'raw_code' => null,
            ];
        }

        $response->throw();

        if (! is_array($payload) || ! array_key_exists('responseCode', $payload)) {
            throw new UnexpectedValueException('Bakong returned an invalid transaction response.');
        }

        $rawCode = $payload['responseCode'];
        $paid = $rawCode === 0 || $rawCode === '0';

        if ($paid) {
            $this->recordSuccessfulPayment($md5);

            return [
                'paid' => true,
                'limit_reached' => false,
                'md5' => $md5,
                'message' => is_string($message) && trim($message) !== ''
                    ? $message
                    : 'Payment confirmed.',
                'raw_code' => $rawCode,
                'details' => $payload['data'] ?? null,
                'response' => $payload,
            ];
        }

        return [
            'paid' => false,
            'limit_reached' => false,
            'md5' => $md5,
            'message' => is_string($message) && trim($message) !== ''
                ? $message
                : 'Payment has not been confirmed yet.',
            'raw_code' => $rawCode,
            'details' => $payload['data'] ?? null,
            'response' => $payload,
        ];
    }

    public function getDailyRequestCount(): int
    {
        return (int) Cache::get($this->dailyRequestCacheKey(), 0);
    }

    public function isDailyLimitReached(): bool
    {
        return $this->getDailyRequestCount() >= self::DAILY_LIMIT;
    }

    public function recordSuccessfulPayment(string $md5): int
    {
        $countedMd5Key = 'bakong_counted_md5_'.$md5;
        if (! Cache::add($countedMd5Key, true, now()->endOfDay())) {
            return $this->getDailyRequestCount();
        }

        $dailyRequestCacheKey = $this->dailyRequestCacheKey();
        Cache::add($dailyRequestCacheKey, 0, now()->endOfDay());
        Cache::increment($dailyRequestCacheKey);

        return $this->getDailyRequestCount();
    }

    private function dailyRequestCacheKey(): string
    {
        return 'bakong_daily_requests_'.now()->format('Y-m-d');
    }

    private function formatTag(string $id, string $value): string
    {
        return $id.str_pad((string) strlen($value), 2, '0', STR_PAD_LEFT).$value;
    }

    private function crc16Ccitt(string $payload): string
    {
        $crc = 0xFFFF;
        for ($index = 0, $length = strlen($payload); $index < $length; $index++) {
            $crc ^= ord($payload[$index]) << 8;
            for ($bit = 0; $bit < 8; $bit++) {
                $crc = ($crc & 0x8000) !== 0
                    ? (($crc << 1) ^ 0x1021) & 0xFFFF
                    : ($crc << 1) & 0xFFFF;
            }
        }

        return strtoupper(str_pad(dechex($crc), 4, '0', STR_PAD_LEFT));
    }
}
