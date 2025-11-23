<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::dropIfExists('work_tickets');
        Schema::dropIfExists('job_order_items');
        Schema::dropIfExists('job_orders');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Note: This migration only drops tables, so we don't recreate them in down()
        // If you need to recreate these tables, you would need to run the original migrations
    }
};
