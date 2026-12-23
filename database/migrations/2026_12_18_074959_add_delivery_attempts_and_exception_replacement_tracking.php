<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->unsignedTinyInteger('delivery_attempt_count')->default(0);
        });

        Schema::table('delivery_exceptions', function (Blueprint $table): void {
            $table->string('replacement_tracking_number')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('delivery_exceptions', function (Blueprint $table): void {
            $table->dropColumn('replacement_tracking_number');
        });

        Schema::table('orders', function (Blueprint $table): void {
            $table->dropColumn('delivery_attempt_count');
        });
    }
};
