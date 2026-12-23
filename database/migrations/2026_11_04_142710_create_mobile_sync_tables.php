<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('cart_items') || Schema::hasTable('wishlists')) {
            return;
        }
    }

    public function down(): void {}
};
