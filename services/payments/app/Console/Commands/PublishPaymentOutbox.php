<?php

namespace PaymentService\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use PaymentService\Models\OutboxEvent;

#[Signature('payments:publish-outbox {--loop : Continue polling for pending events}')]
#[Description('Deliver payment events to the monolith with retries')]
class PublishPaymentOutbox extends Command
{
    public function handle(): int
    {
        $webhookUrl = (string) config('services.monolith_webhook_url');
        $secret = (string) config('services.webhook_secret');
        if (! filter_var($webhookUrl, FILTER_VALIDATE_URL) || strlen($secret) < 32) {
            $this->error('MONOLITH_PAYMENT_WEBHOOK_URL and PAYMENT_SERVICE_WEBHOOK_SECRET must be configured.');

            return self::FAILURE;
        }

        do {
            $event = $this->claimNextEvent();
            if ($event === null) {
                if (! $this->option('loop')) {
                    return self::SUCCESS;
                }

                sleep(1);

                continue;
            }

            $this->deliver($event, $webhookUrl, $secret);
        } while ($this->option('loop'));

        return self::SUCCESS;
    }

    private function claimNextEvent(): ?OutboxEvent
    {
        return DB::transaction(function (): ?OutboxEvent {
            $event = OutboxEvent::query()
                ->whereNull('delivered_at')
                ->whereNull('failed_at')
                ->where('next_attempt_at', '<=', now())
                ->where(fn ($query) => $query->whereNull('locked_at')->orWhere('locked_at', '<', now()->subMinutes(2)))
                ->orderBy('created_at')
                ->lock('FOR UPDATE SKIP LOCKED')
                ->first();

            if ($event === null) {
                return null;
            }

            $event->update([
                'locked_at' => now(),
                'attempts' => $event->attempts + 1,
            ]);

            return $event->fresh();
        }, attempts: 3);
    }

    private function deliver(OutboxEvent $event, string $webhookUrl, string $secret): void
    {
        $body = json_encode($event->payload, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
        $timestamp = (string) now()->timestamp;
        $signature = hash_hmac('sha256', $timestamp.'.'.$body, $secret);

        try {
            $response = Http::acceptJson()
                ->withHeaders([
                    'X-Payment-Timestamp' => $timestamp,
                    'X-Payment-Signature' => $signature,
                    'X-Correlation-ID' => $event->payload['correlation_id'],
                    'Idempotency-Key' => $event->event_id,
                ])
                ->connectTimeout(3)
                ->timeout(8)
                ->withBody($body, 'application/json')
                ->post($webhookUrl);

            if ($response->successful()) {
                $event->update([
                    'delivered_at' => now(),
                    'locked_at' => null,
                    'last_error' => null,
                ]);

                return;
            }

            $this->recordFailure($event, 'Monolith webhook returned HTTP '.$response->status());
        } catch (ConnectionException $exception) {
            report($exception);
            $this->recordFailure($event, 'Monolith webhook connection failed.');
        }
    }

    private function recordFailure(OutboxEvent $event, string $message): void
    {
        $attempts = $event->attempts;
        $event->update([
            'locked_at' => null,
            'last_error' => Str::limit($message, 500),
            'next_attempt_at' => now()->addSeconds(min(3600, 2 ** min($attempts, 11))),
            'failed_at' => $attempts >= 20 ? now() : null,
        ]);
    }
}
