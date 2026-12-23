<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')->whereNull('role')->update(['role' => 'customer']);

        Schema::table('users', function (Blueprint $table): void {
            $table->string('role')->default('customer')->change();
        });
    }

    public function down(): void
    {
        DB::table('users')->where('role', 'user')->update(['role' => 'customer']);

        Schema::table('users', function (Blueprint $table): void {
            $table->enum('role', ['customer', 'admin', 'cashier', 'staff', 'delivery'])->default('customer')->change();
        });
    }
};
