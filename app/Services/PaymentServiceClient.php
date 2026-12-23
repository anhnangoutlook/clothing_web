<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;
use UnexpectedValueException;

class PaymentServiceClient
{
    public function enabled(): bool
    {
        return filled(config('services.payment_service.url'));
    }

    /**
     * @return array{payment_intent_id: string, qr: string, md5: string}
     */
    public function createKhqrIntent(
        string $transactionId,
        int $amountMinor,
        string $currency,
        string $billNumber,
        ?string $correlationId = null,
    ): array {
        $payload = $this->send(
            '/v1/khqr/intents',
            $transactionId,
            $correlationId,
            [
                'amount_minor' => $amountMinor,
                'currency' => $currency,
                'bill_number' => $billNumber,
            ],
        );

        if (! is_string($payload['payment_intent_id'] ?? null)
            || ! Str::isUuid($payload['payment_intent_id'])
            || ! is_string($payload['qr'] ?? null)
            || ! is_string($payload['md5'] ?? null)
            || ! preg_match('/\A[a-f0-9]{32}\z/i', $payload['md5'])) {
            throw new UnexpectedValueException('Payment service returned an invalid KHQR intent.');
        }

        return [
            'payment_intent_id' => $payload['payment_intent_id'],
            'qr' => $payload['qr'],
            'md5' => $payload['md5'],
        ];
    }

    /**
     * @return array{success: bool, paid: bool, limit_reached: bool, md5: string, message: string}
     */
    public function verifyKhqrIntent(
        string $transactionId,
        string $md5,
        ?string $correlationId = null,
    ): array {
        $payload = $this->send(
            '/v1/khqr/intents/'.rawurlencode($transactionId).'/verify',
            $transactionId,
            $correlationId,
            ['md5' => $md5],
            allowNotFound: true,
        );

        if (! is_bool($payload['paid'] ?? null)
            || ! is_bool($payload['limit_reached'] ?? null)
            || ! is_string($payload['md5'] ?? null)
            || ! is_string($payload['message'] ?? null)) {
            throw new UnexpectedValueException('Payment service returned an invalid verification response.');
        }

        return [
            'success' => (bool) ($payload['success'] ?? false),
            'paid' => $payload['paid'],
            'limit_reached' => $payload['limit_reached'],
            'md5' => $payload['md5'],
            'message' => $payload['message'],
        ];
    }

    /**
     * @param  array<string, int|string|null>  $body
     * @return array<string, mixed>
     */
    private function send(
        string $path,
        string $transactionId,
        ?string $correlationId,
        array $body,
        bool $allowNotFound = false,
    ): array {
        $baseUrl = rtrim((string) config('services.payment_service.url'), '/');
        $token = (string) config('services.payment_service.token');
        if ($baseUrl === '' || $token === '') {
            throw new PaymentServiceUnavailable('Payment service is not configured.');
        }

        $correlationId = $correlationId !== null && Str::isUuid($correlationId)
            ? $correlationId
            : $transactionId;

        try {
            $response = Http::withToken($token)
                ->acceptJson()
                ->withHeaders([
                    'Idempotency-Key' => $transactionId,
                    'X-Correlation-ID' => $correlationId,
                ])
                ->connectTimeout(2)
                ->timeout(7)
                ->retry(
                    [150, 500],
                    0,
                    static fn (Throwable $exception): bool => $exception instanceof ConnectionException
                        || ($exception instanceof RequestException
                            && ($exception->response->serverError() || $exception->response->status() === 429)),
                    throw: false,
                )
                ->post($baseUrl.$path, $body);
        } catch (ConnectionException $exception) {
            throw new PaymentServiceUnavailable(
                'Payment service is temporarily unavailable. Retry with the same transaction.',
                previous: $exception,
            );
        }

        return $this->decodeResponse($response, $allowNotFound);
    }

    /**
     * @return array<string, mixed>
     */
    private function decodeResponse(Response $response, bool $allowNotFound): array
    {
        if ($allowNotFound && $response->notFound()) {
            throw new PaymentIntentNotFound('Payment intent was not found.');
        }

        if ($response->serverError() || $response->status() === 429) {
            throw new PaymentServiceUnavailable('Payment service is temporarily unavailable.');
        }

        if (! $response->successful()) {
            throw new HttpException(502, 'Payment service rejected the request.');
        }

        $payload = $response->json();
        if (! is_array($payload)) {
            throw new UnexpectedValueException('Payment service returned invalid JSON.');
        }

        return $payload;
    }
}
