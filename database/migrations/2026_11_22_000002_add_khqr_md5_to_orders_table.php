<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('orders', 'khqr_md5')) {
            Schema::table('orders', function (Blueprint $table): void {
                $table->string('khqr_md5', 32)->nullable()->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('orders', 'khqr_md5')) {
            Schema::table('orders', function (Blueprint $table): void {
                $table->dropIndex(['khqr_md5']);
                $table->dropColumn('khqr_md5');
            });
        }
    }
};
