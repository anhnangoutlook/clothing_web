<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('coupons', function (Blueprint $table): void {
            $table->string('type', 16)->default('percent');
            $table->decimal('value', 10, 2)->default(0);
            $table->decimal('min_order_amount', 10, 2)->default(0);
            $table->unsignedInteger('max_uses')->nullable();
            $table->unsignedInteger('used_count')->default(0);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        DB::table('coupons')->update([
            'code' => DB::raw('UPPER(code)'),
            'value' => DB::raw('discount_percentage'),
            'expires_at' => DB::raw('valid_until'),
        ]);

        Schema::table('coupons', function (Blueprint $table): void {
            $table->unique('code');
        });

        Schema::table('orders', function (Blueprint $table): void {
            if (! Schema::hasColumn('orders', 'coupon_code')) {
                $table->string('coupon_code', 64)->nullable();
            }
            if (! Schema::hasColumn('orders', 'discount_amount')) {
                $table->decimal('discount_amount', 10, 2)->default(0);
            }
            if (! Schema::hasColumn('orders', 'payment_verified_at')) {
                $table->timestamp('payment_verified_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropColumn(['coupon_code', 'discount_amount', 'payment_verified_at']);
        });

        Schema::table('coupons', function (Blueprint $table): void {
            $table->dropUnique('coupons_code_unique');
            $table->dropColumn(['type', 'value', 'min_order_amount', 'max_uses', 'used_count', 'expires_at', 'created_at', 'updated_at']);
        });
    }
};
