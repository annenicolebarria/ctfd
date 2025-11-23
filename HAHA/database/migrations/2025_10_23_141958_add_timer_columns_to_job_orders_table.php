<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('job_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('job_orders', 'fabrication_time'))
                $table->integer('fabrication_time')->nullable();
            if (!Schema::hasColumn('job_orders', 'packaging_time'))
                $table->integer('packaging_time')->nullable();
            if (!Schema::hasColumn('job_orders', 'quality_check_time'))
                $table->integer('quality_check_time')->nullable();
            if (!Schema::hasColumn('job_orders', 'labeling_time'))
                $table->integer('labeling_time')->nullable();
            if (!Schema::hasColumn('job_orders', 'total_time_mins'))
                $table->integer('total_time_mins')->nullable();
            if (!Schema::hasColumn('job_orders', 'countdown_ends_at'))
                $table->timestamp('countdown_ends_at')->nullable();
        });
    }

    public function down()
    {
        Schema::table('job_orders', function (Blueprint $table) {
            $table->dropColumn([
                'fabrication_time',
                'packaging_time',
                'quality_check_time',
                'labeling_time',
                'total_time_mins',
                'countdown_ends_at',
            ]);
        });
    }
};
