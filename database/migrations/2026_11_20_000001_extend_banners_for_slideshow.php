<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('banners', function (Blueprint $table): void {
            if (! Schema::hasColumn('banners', 'eyebrow')) {
                $table->string('eyebrow')->nullable();
            }
            if (! Schema::hasColumn('banners', 'subtitle')) {
                $table->text('subtitle')->nullable();
            }
            if (! Schema::hasColumn('banners', 'button_text')) {
                $table->string('button_text')->nullable();
            }
            if (! Schema::hasColumn('banners', 'sort_order')) {
                $table->unsignedSmallInteger('sort_order')->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('banners', function (Blueprint $table): void {
            $columns = array_filter(
                ['eyebrow', 'subtitle', 'button_text', 'sort_order'],
                fn (string $column): bool => Schema::hasColumn('banners', $column),
            );

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
