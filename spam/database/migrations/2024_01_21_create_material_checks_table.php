<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('material_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('raw_material_id')->constrained()->onDelete('cascade');
            $table->foreignId('checked_by')->constrained('users');
            $table->decimal('previous_stock', 10, 2);
            $table->decimal('current_stock', 10, 2);
            $table->enum('status', ['normal', 'low', 'critical'])->default('normal');
            $table->text('notes')->nullable();
            $table->datetime('check_date');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('material_checks');
    }
}; 