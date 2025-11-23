<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('status', ['active', 'disabled', 'banned', 'restricted'])->default('active');
            $table->text('status_reason')->nullable();
            $table->string('courier_name')->nullable()->after('status_reason');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['status', 'status_reason', 'courier_name']);
        });
    }
}; 