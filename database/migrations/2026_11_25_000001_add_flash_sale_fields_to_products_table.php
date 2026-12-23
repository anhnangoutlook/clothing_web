<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('products', 'flash_sale_price')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->decimal('flash_sale_price', 10, 2)->nullable();
            });
        }

        if (! Schema::hasColumn('products', 'flash_sale_ends_at')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->timestamp('flash_sale_ends_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('products', 'flash_sale_price')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->dropColumn('flash_sale_price');
            });
        }

        if (Schema::hasColumn('products', 'flash_sale_ends_at')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->dropColumn('flash_sale_ends_at');
            });
        }
    }
};
