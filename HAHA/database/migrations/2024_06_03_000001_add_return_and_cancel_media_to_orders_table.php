<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'return_media')) {
                $table->json('return_media')->nullable();
            }
            if (!Schema::hasColumn('orders', 'cancel_media')) {
                $table->json('cancel_media')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'return_media')) {
                $table->dropColumn('return_media');
            }
            if (Schema::hasColumn('orders', 'cancel_media')) {
                $table->dropColumn('cancel_media');
            }
        });
    }
}; 