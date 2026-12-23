<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consent_preferences', function (Blueprint $table): void {
            $table->id();
            $table->string('subject_type', 16);
            $table->string('subject_id', 64);
            $table->string('purpose', 32);
            $table->string('channel', 24);
            $table->boolean('granted')->default(false);
            $table->string('policy_version', 32)->nullable();
            $table->timestamp('consented_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();
            $table->unique(['subject_type', 'subject_id', 'purpose', 'channel'], 'consent_subject_purpose_channel_unique');
            $table->index(['purpose', 'channel', 'granted']);
        });

        Schema::create('business_events', function (Blueprint $table): void {
            $table->uuid('event_id')->primary();
            $table->string('event_name', 80);
            $table->unsignedSmallInteger('schema_version')->default(1);
            $table->string('actor_type', 16)->nullable();
            $table->string('actor_id', 64)->nullable();
            $table->string('object_type', 48)->nullable();
            $table->string('object_id', 64)->nullable();
            $table->string('source', 24);
            $table->string('consent_purpose', 32);
            $table->string('consent_channel', 24);
            $table->boolean('consent_granted');
            $table->foreignId('consent_preference_id')->nullable()->constrained('consent_preferences')->nullOnDelete();
            $table->uuid('correlation_id');
            $table->json('properties')->nullable();
            $table->timestamp('occurred_at');
            $table->timestamps();
            $table->index(['event_name', 'occurred_at']);
            $table->index(['actor_type', 'actor_id', 'occurred_at']);
            $table->index(['object_type', 'object_id', 'occurred_at']);
            $table->index('correlation_id');
        });

        Schema::create('business_event_aggregates', function (Blueprint $table): void {
            $table->id();
            $table->date('metric_date');
            $table->string('event_name', 80);
            $table->string('source', 24);
            $table->unsignedBigInteger('event_count')->default(0);
            $table->timestamps();
            $table->unique(['metric_date', 'event_name', 'source'], 'business_event_aggregate_unique');
        });

        Schema::create('growth_request_metrics', function (Blueprint $table): void {
            $table->id();
            $table->date('metric_date');
            $table->string('route_name', 120);
            $table->unsignedSmallInteger('status_class');
            $table->unsignedBigInteger('request_count')->default(0);
            $table->unsignedBigInteger('error_count')->default(0);
            $table->unsignedBigInteger('total_latency_ms')->default(0);
            $table->unsignedInteger('max_latency_ms')->default(0);
            $table->timestamps();
            $table->unique(['metric_date', 'route_name', 'status_class'], 'growth_request_metric_unique');
            $table->index('metric_date');
        });

        Schema::create('creator_profiles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users', 'user_id')->cascadeOnDelete();
            $table->string('public_name', 120);
            $table->string('social_handle', 120)->nullable();
            $table->string('website_url', 255)->nullable();
            $table->text('bio')->nullable();
            $table->text('disclosure_text');
            $table->string('terms_version', 32);
            $table->timestamp('terms_accepted_at');
            $table->string('status', 24)->default('pending_review');
            $table->foreignId('reviewed_by')->nullable()->constrained('users', 'user_id')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_note')->nullable();
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });

        Schema::create('creator_follows', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users', 'user_id')->cascadeOnDelete();
            $table->foreignId('creator_profile_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'creator_profile_id'], 'creator_follow_unique');
        });

        Schema::create('creator_campaigns', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('creator_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->constrained('users', 'user_id');
            $table->string('name', 160);
            $table->text('brief');
            $table->text('terms');
            $table->text('disclosure_text');
            $table->string('status', 24)->default('draft');
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->unsignedTinyInteger('attribution_window_days')->default(30);
            $table->string('reward_type', 16)->default('percent');
            $table->decimal('reward_value', 10, 2)->default(0);
            $table->unsignedSmallInteger('hold_days')->default(30);
            $table->unsignedTinyInteger('holdout_percent')->default(0);
            $table->timestamp('terms_accepted_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users', 'user_id')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'starts_at', 'ends_at']);
        });

        Schema::create('referral_codes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('creator_campaign_id')->constrained()->cascadeOnDelete();
            $table->string('code', 32)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('growth_assignments', function (Blueprint $table): void {
            $table->id();
            $table->string('campaign_type', 24);
            $table->unsignedBigInteger('campaign_id');
            $table->string('subject_type', 16);
            $table->string('subject_id', 64);
            $table->string('group_name', 16);
            $table->timestamp('assigned_at');
            $table->timestamps();
            $table->unique(['campaign_type', 'campaign_id', 'subject_type', 'subject_id'], 'growth_assignment_subject_unique');
            $table->index(['campaign_type', 'campaign_id', 'group_name']);
        });

        Schema::create('growth_assignment_outcomes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('growth_assignment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->constrained('orders', 'order_id')->cascadeOnDelete();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->unique(['growth_assignment_id', 'order_id'], 'growth_assignment_order_unique');
            $table->index(['order_id', 'completed_at']);
        });

        Schema::create('referral_attributions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('referral_code_id')->constrained()->restrictOnDelete();
            $table->foreignId('creator_campaign_id')->constrained()->restrictOnDelete();
            $table->foreignId('creator_profile_id')->constrained()->restrictOnDelete();
            $table->foreignId('order_id')->nullable()->unique()->constrained('orders', 'order_id')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users', 'user_id')->nullOnDelete();
            $table->string('device_hash', 64)->nullable();
            $table->string('status', 20)->default('attributed');
            $table->timestamp('attributed_at');
            $table->timestamp('expires_at');
            $table->uuid('correlation_id');
            $table->timestamps();
            $table->index(['device_hash', 'attributed_at']);
            $table->index(['status', 'expires_at']);
        });

        Schema::create('creator_rewards', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('referral_attribution_id')->unique()->constrained()->restrictOnDelete();
            $table->foreignId('order_id')->unique()->constrained('orders', 'order_id')->restrictOnDelete();
            $table->foreignId('creator_profile_id')->constrained()->restrictOnDelete();
            $table->decimal('amount', 10, 2);
            $table->string('status', 16)->default('held');
            $table->timestamp('eligible_at')->nullable();
            $table->timestamp('released_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('reversed_at')->nullable();
            $table->string('reason', 255)->nullable();
            $table->timestamps();
            $table->index(['status', 'eligible_at']);
        });

        Schema::create('local_stores', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 160);
            $table->string('region', 120);
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->unsignedInteger('radius_meters')->default(5000);
            $table->time('opens_at')->nullable();
            $table->time('closes_at')->nullable();
            $table->string('timezone', 64)->default('Asia/Phnom_Penh');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['region', 'is_active']);
        });

        Schema::create('local_offers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('local_store_id')->constrained()->cascadeOnDelete();
            $table->string('title', 160);
            $table->text('description');
            $table->string('offer_type', 16);
            $table->decimal('offer_value', 10, 2);
            $table->timestamp('starts_at');
            $table->timestamp('ends_at');
            $table->unsignedInteger('stock_limit')->nullable();
            $table->unsignedInteger('stock_claimed')->default(0);
            $table->unsignedInteger('max_redemptions')->nullable();
            $table->unsignedInteger('redemptions_count')->default(0);
            $table->unsignedTinyInteger('holdout_percent')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['is_active', 'starts_at', 'ends_at']);
        });

        Schema::create('local_offer_redemptions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('local_offer_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users', 'user_id')->nullOnDelete();
            $table->string('device_hash', 64)->nullable();
            $table->string('claim_code', 40)->unique();
            $table->string('status', 16)->default('claimed');
            $table->timestamp('claimed_at');
            $table->timestamp('expires_at');
            $table->timestamps();
            $table->index(['local_offer_id', 'status', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('local_offer_redemptions');
        Schema::dropIfExists('local_offers');
        Schema::dropIfExists('local_stores');
        Schema::dropIfExists('creator_rewards');
        Schema::dropIfExists('referral_attributions');
        Schema::dropIfExists('growth_assignment_outcomes');
        Schema::dropIfExists('growth_assignments');
        Schema::dropIfExists('referral_codes');
        Schema::dropIfExists('creator_campaigns');
        Schema::dropIfExists('creator_follows');
        Schema::dropIfExists('creator_profiles');
        Schema::dropIfExists('growth_request_metrics');
        Schema::dropIfExists('business_event_aggregates');
        Schema::dropIfExists('business_events');
        Schema::dropIfExists('consent_preferences');
    }
};
