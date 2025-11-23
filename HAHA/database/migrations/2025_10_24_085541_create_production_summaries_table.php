<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('production_summaries', function (Blueprint $table) {
            $table->id();

            // Reference to the original record (optional but useful)
            $table->string('source_type');     // 'Finished Goods Checker' | 'Job Order' | 'Raw Material'
            $table->unsignedBigInteger('source_id')->nullable(); // id sa source table

            // Display fields
            $table->string('name')->nullable();        // product/material name
            $table->string('category')->nullable();    // e.g. product category or 'Raw Material'
            $table->string('status')->nullable();      // 'Complete' | 'In Stock' | 'Low Stock' | 'Rejected'
            $table->integer('quantity')->default(0);
            $table->decimal('revenue', 12, 2)->default(0); // keep 0 for raw materials
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['source_type', 'status']);
            $table->index(['source_type', 'source_id']);
        });
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('production_summaries');
    }
};
