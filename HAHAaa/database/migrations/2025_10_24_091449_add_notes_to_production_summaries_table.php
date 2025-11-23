<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('production_summaries', function (Blueprint $table) {
            $table->text('notes')->nullable()->after('revenue');
        });
    }

    public function down()
    {
        Schema::table('production_summaries', function (Blueprint $table) {
            $table->dropColumn('notes');
        });
    }

};
