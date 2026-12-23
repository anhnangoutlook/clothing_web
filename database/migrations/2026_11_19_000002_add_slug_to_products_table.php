<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('products', 'slug')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->string('slug')->nullable()->unique();
            });
        }

        DB::table('products')->whereNull('slug')->orderBy('product_id')->chunkById(100, function (Collection $products): void {
            foreach ($products as $product) {
                $name = $product->name ?? $product->product_name ?? 'product';
                $slug = (Str::slug($name) ?: 'product').'-'.$product->product_id;

                DB::table('products')->where('product_id', $product->product_id)->update([
                    'slug' => $slug,
                ]);
            }
        }, 'product_id');
    }

    public function down(): void
    {
        if (Schema::hasColumn('products', 'slug')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->dropUnique('products_slug_unique');
                $table->dropColumn('slug');
            });
        }
    }
};
