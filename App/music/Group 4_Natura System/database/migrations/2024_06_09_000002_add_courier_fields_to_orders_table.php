<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('courier')->nullable()->after('order_status');
            $table->unsignedBigInteger('courier_admin_id')->nullable()->after('courier');
            $table->foreign('courier_admin_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['courier_admin_id']);
            $table->dropColumn(['courier', 'courier_admin_id']);
        });
    }
}; 