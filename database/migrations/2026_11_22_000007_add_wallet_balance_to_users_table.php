<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'wallet_balance')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->decimal('wallet_balance', 10, 2)->default(0);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'wallet_balance')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->dropColumn('wallet_balance');
            });
        }
    }
};
