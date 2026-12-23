<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->uuid('payment_service_intent_id')->nullable()->unique();
            $table->char('payment_currency', 3)->nullable();
            $table->unsignedBigInteger('payment_amount_minor')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropUnique(['payment_service_intent_id']);
            $table->dropColumn([
                'payment_service_intent_id',
                'payment_currency',
                'payment_amount_minor',
            ]);
        });
    }
};
