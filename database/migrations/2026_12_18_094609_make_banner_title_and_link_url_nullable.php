<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('banners', function (Blueprint $table): void {
            $table->string('title')->nullable()->change();
            $table->string('link_url')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('banners')->whereNull('title')->update(['title' => '']);
        DB::table('banners')->whereNull('link_url')->update(['link_url' => '']);

        Schema::table('banners', function (Blueprint $table): void {
            $table->string('title')->nullable(false)->change();
            $table->string('link_url')->nullable(false)->change();
        });
    }
};
