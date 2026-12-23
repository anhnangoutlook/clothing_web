<?php

namespace PaymentService\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use PaymentService\Tests\TestCase;

class PaymentIntentControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.payment_service_token' => str_repeat('t', 40),
            'services.bakong.account_id' => 'merchant@bank',
            'services.bakong.token' => 'bakong-token',
            'services.bakong.base_url' => 'https://bakong.test/v1',
        ]);
    }

    public function test_create_intent_is_idempotent_for_the_same_request(): void
    {
        Http::preventStrayRequests();

        $idempotencyKey = (string) Str::uuid();
        $correlationId = (string) Str::uuid();
        $payload = ['amount_minor' => 1000, 'currency' => 'USD', 'bill_number' => 'PAYMENT001'];

        $first = $this->withHeaders($this->headers($idempotencyKey, $correlationId))
            ->postJson('/api/v1/khqr/intents', $payload)
            ->assertCreated();
        $second = $this->withHeaders($this->headers($idempotencyKey, $correlationId))
            ->postJson('/api/v1/khqr/intents', $payload)
            ->assertOk();

        $this->assertSame($first->json('payment_intent_id'), $second->json('payment_intent_id'));
        $this->assertSame($first->json('md5'), $second->json('md5'));
        $this->assertDatabaseCount('payment_intents', 1);
    }

    public function test_idempotency_key_cannot_be_reused_with_different_amount(): void
    {
        Http::preventStrayRequests();

        $idempotencyKey = (string) Str::uuid();
        $headers = $this->headers($idempotencyKey, (string) Str::uuid());
        $this->withHeaders($headers)->postJson('/api/v1/khqr/intents', [
            'amount_minor' => 1000,
            'currency' => 'USD',
        ])->assertCreated();

        $this->withHeaders($headers)->postJson('/api/v1/khqr/intents', [
            'amount_minor' => 1200,
            'currency' => 'USD',
        ])->assertConflict();

        $this->assertDatabaseCount('payment_intents', 1);
    }

    public function test_paid_verification_writes_one_outbox_event(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'bakong.test/v1/check_transaction_by_md5' => Http::response(['responseCode' => 0], 200),
        ]);

        $idempotencyKey = (string) Str::uuid();
        $headers = $this->headers($idempotencyKey, (string) Str::uuid());
        $intent = $this->withHeaders($headers)->postJson('/api/v1/khqr/intents', [
            'amount_minor' => 1000,
            'currency' => 'USD',
        ])->assertCreated();

        $this->withHeaders($headers)
            ->postJson('/api/v1/khqr/intents/'.$idempotencyKey.'/verify', ['md5' => $intent->json('md5')])
            ->assertOk()
            ->assertJsonPath('paid', true);

        $this->assertDatabaseHas('payment_intents', [
            'idempotency_key' => $idempotencyKey,
            'status' => 'paid',
        ]);
        $this->assertDatabaseCount('outbox_events', 1);

        $this->withHeaders($headers)
            ->postJson('/api/v1/khqr/intents/'.$idempotencyKey.'/verify', ['md5' => $intent->json('md5')])
            ->assertOk()
            ->assertJsonPath('paid', true);

        $this->assertDatabaseCount('outbox_events', 1);
    }

    public function test_unpaid_verification_reports_success_false_without_writing_an_outbox_event(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'bakong.test/v1/check_transaction_by_md5' => Http::response(['responseCode' => 1], 200),
        ]);

        $idempotencyKey = (string) Str::uuid();
        $headers = $this->headers($idempotencyKey, (string) Str::uuid());
        $intent = $this->withHeaders($headers)->postJson('/api/v1/khqr/intents', [
            'amount_minor' => 1000,
            'currency' => 'USD',
        ])->assertCreated();

        $this->withHeaders($headers)
            ->postJson('/api/v1/khqr/intents/'.$idempotencyKey.'/verify', ['md5' => $intent->json('md5')])
            ->assertOk()
            ->assertJsonPath('success', false)
            ->assertJsonPath('paid', false);

        $this->assertDatabaseCount('outbox_events', 0);
    }

    public function test_outbox_delivers_a_signed_event_and_marks_it_delivered(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'bakong.test/v1/check_transaction_by_md5' => Http::response(['responseCode' => 0], 200),
            'monolith.test/api/internal/payments/events' => Http::response(['accepted' => true], 200),
        ]);
        $secret = str_repeat('s', 40);
        config([
            'services.webhook_secret' => $secret,
            'services.monolith_webhook_url' => 'https://monolith.test/api/internal/payments/events',
        ]);

        $idempotencyKey = (string) Str::uuid();
        $headers = $this->headers($idempotencyKey, (string) Str::uuid());
        $intent = $this->withHeaders($headers)->postJson('/api/v1/khqr/intents', [
            'amount_minor' => 1000,
            'currency' => 'USD',
        ])->assertCreated();
        $this->withHeaders($headers)
            ->postJson('/api/v1/khqr/intents/'.$idempotencyKey.'/verify', ['md5' => $intent->json('md5')])
            ->assertOk();

        $this->assertSame(0, Artisan::call('payments:publish-outbox'));

        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://monolith.test/api/internal/payments/events'
            && hash_equals(
                hash_hmac(
                    'sha256',
                    $request->header('X-Payment-Timestamp')[0].'.'.$request->body(),
                    $secret,
                ),
                $request->header('X-Payment-Signature')[0],
            ));
        $this->assertTrue(DB::table('outbox_events')->whereNotNull('delivered_at')->exists());
    }

    public function test_payment_api_requires_service_authentication(): void
    {
        $this->postJson('/api/v1/khqr/intents', [
            'amount_minor' => 1000,
            'currency' => 'USD',
        ], ['Idempotency-Key' => (string) Str::uuid()])
            ->assertUnauthorized();
    }

    private function headers(string $idempotencyKey, string $correlationId): array
    {
        return [
            'Authorization' => 'Bearer '.str_repeat('t', 40),
            'Idempotency-Key' => $idempotencyKey,
            'X-Correlation-ID' => $correlationId,
        ];
    }
}
