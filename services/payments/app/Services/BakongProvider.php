<?php

namespace PaymentService\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use LogicException;
use UnexpectedValueException;

class BakongProvider
{
    public function generate(int $amountMinor, string $currency, string $billNumber): array
    {
        if ($amountMinor < 1 || ! in_array($currency, ['USD', 'KHR'], true)) {
            throw new InvalidArgumentException('Unsupported KHQR amount or currency.');
        }

        $accountId = trim((string) config('services.bakong.account_id'));
        if ($accountId === '') {
            throw new LogicException('Bakong account ID is not configured.');
        }

        $amount = $currency === 'KHR'
            ? (string) $amountMinor
            : $this->formatUsd($amountMinor);
        if (strlen($amount) > 13) {
            throw new InvalidArgumentException('KHQR amount exceeds the EMVCo limit.');
        }

        $merchantName = $this->cleanText((string) config('services.bakong.merchant_name'), 25, 'KakaShop');
        $merchantCity = $this->cleanText((string) config('services.bakong.merchant_city'), 15, 'Phnom Penh');
        $creation = (string) (int) (microtime(true) * 1000);
        $expiration = (string) ((int) (microtime(true) * 1000) + 300_000);
        $timestamp = $this->tag('00', $creation).$this->tag('01', $expiration);
        $payload = implode('', [
            $this->tag('00', '01'),
            $this->tag('01', '12'),
            $this->tag('29', $this->tag('00', $accountId)),
            $this->tag('52', '5999'),
            $this->tag('53', $currency === 'KHR' ? '116' : '840'),
            $this->tag('54', $amount),
            $this->tag('58', 'KH'),
            $this->tag('59', $merchantName),
            $this->tag('60', $merchantCity),
            $this->tag('62', $this->tag('01', substr(trim($billNumber), 0, 25))),
            $this->tag('99', $timestamp),
            '6304',
        ]);
        $qr = $payload.$this->crc16Ccitt($payload);

        return ['qr' => $qr, 'md5' => md5($qr)];
    }

    public function verify(string $md5): array
    {
        $token = trim((string) config('services.bakong.token'));
        $baseUrl = rtrim((string) config('services.bakong.base_url'), '/');
        if ($token === '' || $baseUrl === '') {
            throw new LogicException('Bakong API credentials are not configured.');
        }

        try {
            $response = Http::withToken($token)
                ->acceptJson()
                ->connectTimeout(3)
                ->timeout(5)
                ->retry([200, 500], 0, throw: false)
                ->post($baseUrl.'/check_transaction_by_md5', ['md5' => $md5]);
        } catch (ConnectionException $exception) {
            throw new ProviderUnavailable('Bakong verification could not connect.', previous: $exception);
        }

        if ($response->status() === 429) {
            return ['paid' => false, 'limit_reached' => true, 'message' => 'KHQR daily request limit reached.'];
        }
        if (! $response->successful()) {
            throw new ProviderUnavailable('Bakong verification is temporarily unavailable.');
        }

        $payload = $response->json();
        if (! is_array($payload) || ! array_key_exists('responseCode', $payload)) {
            throw new UnexpectedValueException('Bakong returned an invalid transaction response.');
        }

        $responseCode = $payload['responseCode'];
        $paid = $responseCode === 0 || $responseCode === '0';
        $message = $payload['responseMessage'] ?? $payload['message'] ?? null;

        return [
            'paid' => $paid,
            'limit_reached' => false,
            'message' => is_string($message) && trim($message) !== ''
                ? $message
                : ($paid ? 'Payment confirmed.' : 'Payment has not been confirmed yet.'),
        ];
    }

    private function formatUsd(int $amountMinor): string
    {
        $whole = intdiv($amountMinor, 100);
        $fraction = $amountMinor % 100;

        return $fraction === 0
            ? (string) $whole
            : rtrim($whole.'.'.str_pad((string) $fraction, 2, '0', STR_PAD_LEFT), '0');
    }

    private function cleanText(string $value, int $maxLength, string $fallback): string
    {
        $cleaned = trim(substr(preg_replace('/[^A-Za-z0-9 ]/', '', $value) ?? '', 0, $maxLength));

        return $cleaned !== '' ? $cleaned : $fallback;
    }

    private function tag(string $id, string $value): string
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
