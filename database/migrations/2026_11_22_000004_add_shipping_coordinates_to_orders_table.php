<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('orders', 'shipping_lat')) {
            Schema::table('orders', function (Blueprint $table): void {
                $table->decimal('shipping_lat', 10, 7)->nullable();
            });
        }

        if (! Schema::hasColumn('orders', 'shipping_lng')) {
            Schema::table('orders', function (Blueprint $table): void {
                $table->decimal('shipping_lng', 10, 7)->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('orders', 'shipping_lat')) {
            Schema::table('orders', function (Blueprint $table): void {
                $table->dropColumn('shipping_lat');
            });
        }

        if (Schema::hasColumn('orders', 'shipping_lng')) {
            Schema::table('orders', function (Blueprint $table): void {
                $table->dropColumn('shipping_lng');
            });
        }
    }
};
