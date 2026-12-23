<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_intents', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('idempotency_key')->unique();
            $table->char('request_hash', 64);
            $table->uuid('correlation_id')->index();
            $table->unsignedBigInteger('amount_minor');
            $table->char('currency', 3);
            $table->string('bill_number', 25)->nullable();
            $table->text('qr_payload');
            $table->char('md5', 32)->unique();
            $table->string('status', 20)->default('pending')->index();
            $table->timestampTz('expires_at');
            $table->timestampTz('paid_at')->nullable();
            $table->timestampsTz();
        });

        Schema::create('outbox_events', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('event_id')->unique();
            $table->foreignUuid('payment_intent_id')->constrained('payment_intents')->cascadeOnDelete();
            $table->string('event_type', 80);
            $table->json('payload');
            $table->unsignedInteger('attempts')->default(0);
            $table->timestampTz('next_attempt_at')->index();
            $table->timestampTz('locked_at')->nullable();
            $table->timestampTz('delivered_at')->nullable();
            $table->timestampTz('failed_at')->nullable();
            $table->string('last_error', 500)->nullable();
            $table->timestampsTz();
            $table->index(['delivered_at', 'failed_at', 'next_attempt_at'], 'outbox_delivery_due_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('outbox_events');
        Schema::dropIfExists('payment_intents');
    }
};
