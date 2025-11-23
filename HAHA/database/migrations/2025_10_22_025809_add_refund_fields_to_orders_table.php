<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Safely add only columns that don't exist yet
            if (!Schema::hasColumn('orders', 'refund_status')) {
                $table->string('refund_status')->nullable();
            }
            if (!Schema::hasColumn('orders', 'refund_reason')) {
                $table->text('refund_reason')->nullable();
            }
            if (!Schema::hasColumn('orders', 'refund_remarks')) {
                $table->text('refund_remarks')->nullable();
            }
        });
    }


    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['refund_status', 'refund_reason', 'refund_remarks']);
        });
    }

};
