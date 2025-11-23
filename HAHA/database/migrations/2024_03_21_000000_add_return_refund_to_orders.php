<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('return_status')->nullable();
            $table->text('return_reason')->nullable();
            $table->timestamp('return_requested_at')->nullable();
            $table->timestamp('return_processed_at')->nullable();
            $table->string('return_processed_by')->nullable();
            $table->json('return_media')->nullable();
            $table->json('cancel_media')->nullable();
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'return_status',
                'return_reason',
                'return_requested_at',
                'return_processed_at',
                'return_processed_by',
                'return_media',
                'cancel_media'
            ]);
        });
    }
}; 