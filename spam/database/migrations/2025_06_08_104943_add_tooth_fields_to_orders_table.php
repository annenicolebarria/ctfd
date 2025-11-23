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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('tooth_type')->nullable();
            $table->string('tooth_shade')->nullable();
            $table->string('jaw_side')->nullable();
            $table->string('tooth_size')->nullable();
            $table->text('additional_notes')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['tooth_type', 'tooth_shade', 'jaw_side', 'tooth_size', 'additional_notes']);
        });
    }
};
