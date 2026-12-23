<?php

namespace PaymentService\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use PaymentService\Models\OutboxEvent;
use PaymentService\Models\PaymentIntent;
use PaymentService\Services\BakongProvider;
use PaymentService\Services\ProviderUnavailable;

class PaymentIntentController extends Controller
{
    public function store(Request $request, BakongProvider $provider): JsonResponse
    {
        $validated = Validator::make($request->all(), [
            'amount_minor' => ['required', 'integer', 'min:1', 'max:999999999999'],
            'currency' => ['required', 'in:USD,KHR'],
            'bill_number' => ['nullable', 'string', 'max:25'],
        ])->validate();

        $idempotencyKey = $request->header('Idempotency-Key');
        abort_unless(is_string($idempotencyKey) && Str::isUuid($idempotencyKey), 400, 'A UUID Idempotency-Key is required.');

        $correlationId = $request->header('X-Correlation-ID', $idempotencyKey);
        abort_unless(Str::isUuid($correlationId), 400, 'X-Correlation-ID must be a UUID.');

        $requestHash = hash('sha256', json_encode([
            'amount_minor' => (int) $validated['amount_minor'],
            'currency' => $validated['currency'],
            'bill_number' => $validated['bill_number'] ?? null,
        ], JSON_THROW_ON_ERROR));

        try {
            $intent = DB::transaction(function () use ($provider, $validated, $idempotencyKey, $correlationId, $requestHash): PaymentIntent {
                $existingIntent = PaymentIntent::query()
                    ->where('idempotency_key', $idempotencyKey)
                    ->lockForUpdate()
                    ->first();

                if ($existingIntent !== null) {
                    abort_unless(hash_equals($existingIntent->request_hash, $requestHash), 409, 'Idempotency key was already used with different payment details.');

                    return $existingIntent;
                }

                $qr = $provider->generate(
                    (int) $validated['amount_minor'],
                    $validated['currency'],
                    $validated['bill_number'] ?? $idempotencyKey,
                );

                return PaymentIntent::query()->create([
                    'id' => (string) Str::uuid(),
                    'idempotency_key' => $idempotencyKey,
                    'request_hash' => $requestHash,
                    'correlation_id' => $correlationId,
                    'amount_minor' => (int) $validated['amount_minor'],
                    'currency' => $validated['currency'],
                    'bill_number' => $validated['bill_number'] ?? null,
                    'qr_payload' => $qr['qr'],
                    'md5' => $qr['md5'],
                    'status' => 'pending',
                    'expires_at' => now()->addMinutes(5),
                ]);
            }, attempts: 3);
        } catch (QueryException $exception) {
            $intent = PaymentIntent::query()->where('idempotency_key', $idempotencyKey)->first();
            if ($intent === null) {
                throw $exception;
            }

            abort_unless(hash_equals($intent->request_hash, $requestHash), 409, 'Idempotency key was already used with different payment details.');
        }

        return response()->json($this->intentPayload($intent), $intent->wasRecentlyCreated ? 201 : 200);
    }

    public function verify(string $idempotencyKey, Request $request, BakongProvider $provider): JsonResponse
    {
        $validated = Validator::make($request->all(), [
            'md5' => ['required', 'string', 'regex:/\A[a-f0-9]{32}\z/i'],
        ])->validate();

        $intent = PaymentIntent::query()->where('idempotency_key', $idempotencyKey)->first();
        if ($intent === null) {
            return response()->json(['message' => 'Payment intent not found.'], 404);
        }
        abort_unless(hash_equals($intent->md5, $validated['md5']), 409, 'Payment reference does not match this intent.');

        if ($intent->status === 'paid') {
            return response()->json($this->verificationPayload($intent, true, 'Payment confirmed.'));
        }
        try {
            $result = $provider->verify($intent->md5);
        } catch (ProviderUnavailable $exception) {
            report($exception);

            return response()->json([
                'success' => false,
                'paid' => false,
                'limit_reached' => false,
                'md5' => $intent->md5,
                'message' => 'Payment verification is temporarily unavailable. Retry with the same transaction.',
            ], 503);
        }

        if (! $result['paid']) {
            return response()->json($this->verificationPayload($intent, false, $result['message'], $result['limit_reached']));
        }

        $intent = DB::transaction(function () use ($intent): PaymentIntent {
            $lockedIntent = PaymentIntent::query()->lockForUpdate()->findOrFail($intent->id);
            if ($lockedIntent->status === 'paid') {
                return $lockedIntent;
            }

            $occurredAt = now();
            $eventId = (string) Str::uuid();
            $payload = [
                'event_id' => $eventId,
                'event_type' => 'payment.succeeded',
                'payment_intent_id' => $lockedIntent->id,
                'transaction_id' => $lockedIntent->idempotency_key,
                'md5' => $lockedIntent->md5,
                'amount_minor' => $lockedIntent->amount_minor,
                'currency' => $lockedIntent->currency,
                'occurred_at' => $occurredAt->toIso8601String(),
                'correlation_id' => $lockedIntent->correlation_id,
            ];

            $lockedIntent->update([
                'status' => 'paid',
                'paid_at' => $occurredAt,
            ]);
            OutboxEvent::query()->create([
                'id' => (string) Str::uuid(),
                'event_id' => $eventId,
                'payment_intent_id' => $lockedIntent->id,
                'event_type' => 'payment.succeeded',
                'payload' => $payload,
                'next_attempt_at' => $occurredAt,
            ]);

            return $lockedIntent->fresh();
        }, attempts: 3);

        return response()->json($this->verificationPayload($intent, true, 'Payment confirmed.'));
    }

    private function intentPayload(PaymentIntent $intent): array
    {
        return [
            'payment_intent_id' => $intent->id,
            'transaction_id' => $intent->idempotency_key,
            'qr' => $intent->qr_payload,
            'md5' => $intent->md5,
            'amount_minor' => $intent->amount_minor,
            'currency' => $intent->currency,
            'status' => $intent->status,
            'expires_at' => $intent->expires_at->toIso8601String(),
            'correlation_id' => $intent->correlation_id,
        ];
    }

    private function verificationPayload(PaymentIntent $intent, bool $paid, string $message, bool $limitReached = false): array
    {
        return [
            'success' => $paid,
            'paid' => $paid,
            'limit_reached' => $limitReached,
            'md5' => $intent->md5,
            'message' => $message,
            'payment_intent_id' => $intent->id,
            'transaction_id' => $intent->idempotency_key,
            'correlation_id' => $intent->correlation_id,
        ];
    }
}
