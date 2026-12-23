<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_addresses', function (Blueprint $table): void {
            $table->string('province_city', 120)->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::table('user_addresses')->whereNull('province_city')->exists()) {
            throw new RuntimeException('Cannot require a province or city while saved addresses have no value.');
        }

        Schema::table('user_addresses', function (Blueprint $table): void {
            $table->string('province_city', 120)->nullable(false)->change();
        });
    }
};
