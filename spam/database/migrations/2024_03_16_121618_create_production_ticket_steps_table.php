<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('production_ticket_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_ticket_id')->constrained('production_tickets');
            $table->string('operation');
            $table->integer('good_pieces')->nullable();
            $table->integer('reject_pieces')->nullable();
            $table->string('operator_name')->nullable();
            $table->date('date')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }
    public function down()
    {
        Schema::dropIfExists('production_ticket_steps');
    }
}; 