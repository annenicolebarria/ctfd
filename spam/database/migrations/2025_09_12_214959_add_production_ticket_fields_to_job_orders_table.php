<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('job_orders', function (Blueprint $table) {
            $table->string('product')->nullable();
            $table->string('shade')->nullable();
            $table->string('issued_by')->nullable();
            $table->date('date_issued')->nullable();
            $table->string('dentin_cn')->nullable();
            $table->string('hals_cn')->nullable();
            $table->string('schn_cn')->nullable();
            $table->date('annealing_date')->nullable();
            $table->string('annealing_time')->nullable();
            $table->text('remarks')->nullable();
            $table->string('po_box_no')->nullable();
            $table->string('sw_on')->nullable();
            $table->json('order_details')->nullable();
            $table->string('stockroom_foreman')->nullable();
            $table->string('stockroom_jo')->nullable();
            $table->string('stockroom_set')->nullable();
            $table->date('stockroom_date')->nullable();
            $table->string('stockroom_mould')->nullable();
            $table->string('final_qc_foreman')->nullable();
            $table->string('final_qc_jo')->nullable();
            $table->string('final_qc_set')->nullable();
            $table->date('final_qc_date')->nullable();
            $table->string('final_qc_mould')->nullable();
            $table->string('finishing_foreman')->nullable();
            $table->string('finishing_jo')->nullable();
            $table->string('finishing_set')->nullable();
            $table->date('finishing_date')->nullable();
            $table->string('finishing_mould')->nullable();
            $table->string('teeth_prep_foreman')->nullable();
            $table->string('teeth_prep_jo')->nullable();
            $table->string('teeth_prep_set')->nullable();
            $table->date('teeth_prep_date')->nullable();
            $table->string('teeth_prep_mould')->nullable();
            $table->string('modulation_foreman')->nullable();
            $table->string('modulation_jo')->nullable();
            $table->string('modulation_set')->nullable();
            $table->date('modulation_date')->nullable();
            $table->string('modulation_mould')->nullable();
        });
    }

    public function down()
    {
        Schema::table('job_orders', function (Blueprint $table) {
            $table->dropColumn([
                'product', 'shade', 'issued_by', 'date_issued', 'dentin_cn', 'hals_cn', 'schn_cn',
                'annealing_date', 'annealing_time', 'remarks', 'po_box_no', 'sw_on', 'order_details',
                'stockroom_foreman', 'stockroom_jo', 'stockroom_set', 'stockroom_date', 'stockroom_mould',
                'final_qc_foreman', 'final_qc_jo', 'final_qc_set', 'final_qc_date', 'final_qc_mould',
                'finishing_foreman', 'finishing_jo', 'finishing_set', 'finishing_date', 'finishing_mould',
                'teeth_prep_foreman', 'teeth_prep_jo', 'teeth_prep_set', 'teeth_prep_date', 'teeth_prep_mould',
                'modulation_foreman', 'modulation_jo', 'modulation_set', 'modulation_date', 'modulation_mould'
            ]);
        });
    }
};