<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('production_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products');
            $table->string('shade')->nullable();
            $table->string('issued_by')->nullable();
            $table->date('date_issued')->nullable();
            $table->string('mould_no')->nullable();
            $table->integer('order_qty')->nullable();
            $table->text('remarks')->nullable();
            $table->integer('total_rejects')->nullable();
            $table->integer('teeth_to_stockroom')->nullable();
            $table->integer('short')->nullable();
            $table->integer('excess')->nullable();
            $table->integer('taken')->nullable();
            $table->timestamps();
        });
    }
    public function down()
    {
        Schema::dropIfExists('production_tickets');
    }
}; 