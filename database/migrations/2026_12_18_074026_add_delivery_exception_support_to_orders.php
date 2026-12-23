<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_status_histories', function (Blueprint $table): void {
            $table->string('reason')->nullable()->after('status');
        });

        Schema::create('delivery_exceptions', function (Blueprint $table): void {
            $table->bigIncrements('delivery_exception_id');
            $table->foreignId('order_id')->constrained('orders', 'order_id')->cascadeOnDelete();
            $table->foreignId('refund_request_id')->nullable()->constrained('refund_requests')->nullOnDelete();
            $table->string('reason');
            $table->string('status')->default('open');
            $table->string('priority')->default('normal');
            $table->text('description')->nullable();
            $table->string('resolution_type')->nullable();
            $table->string('resolution_status')->nullable();
            $table->string('qc_status')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users', 'user_id')->nullOnDelete();
            $table->foreignId('resolved_by')->nullable()->constrained('users', 'user_id')->nullOnDelete();
            $table->string('idempotency_key')->nullable()->unique();
            $table->decimal('refund_amount', 10, 2)->nullable();
            $table->unsignedInteger('replacement_quantity')->default(0);
            $table->unsignedInteger('restocked_quantity')->default(0);
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
            $table->index(['order_id', 'status']);
            $table->index(['reason', 'priority']);
        });

        Schema::table('refund_requests', function (Blueprint $table): void {
            $table->string('idempotency_key')->nullable()->unique()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('refund_requests', function (Blueprint $table): void {
            $table->dropUnique(['idempotency_key']);
            $table->dropColumn('idempotency_key');
        });

        Schema::dropIfExists('delivery_exceptions');

        Schema::table('order_status_histories', function (Blueprint $table): void {
            $table->dropColumn('reason');
        });
    }
};
