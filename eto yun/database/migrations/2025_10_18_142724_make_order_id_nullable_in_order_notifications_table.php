<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('order_notifications', function (Blueprint $table) {
            // ✅ make order_id nullable
            $table->unsignedBigInteger('order_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('order_notifications', function (Blueprint $table) {
            // 🔙 revert to not nullable
            $table->unsignedBigInteger('order_id')->nullable(false)->change();
        });
    }
};
