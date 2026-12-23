<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activity_logs', function (Blueprint $table): void {
            if (! Schema::hasColumn('activity_logs', 'description')) {
                $table->text('description')->nullable();
            }
            if (! Schema::hasColumn('activity_logs', 'subject_type')) {
                $table->string('subject_type')->nullable();
            }
            if (! Schema::hasColumn('activity_logs', 'subject_id')) {
                $table->unsignedBigInteger('subject_id')->nullable();
            }
            if (! Schema::hasColumn('activity_logs', 'ip_address')) {
                $table->string('ip_address', 45)->nullable();
            }
            $table->index('created_at', 'activity_logs_created_at_index');
            $table->index(['role', 'created_at'], 'activity_logs_role_created_at_index');
        });

        DB::table('activity_logs')->whereNull('description')->update([
            'description' => DB::raw("COALESCE(detail, '')"),
        ]);
    }

    public function down(): void
    {
        Schema::table('activity_logs', function (Blueprint $table): void {
            $table->dropIndex('activity_logs_created_at_index');
            $table->dropIndex('activity_logs_role_created_at_index');
            $table->dropColumn(['description', 'subject_type', 'subject_id', 'ip_address']);
        });
    }
};
