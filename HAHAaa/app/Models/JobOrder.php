<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_reference',
        'customer_name',
        'status',
        'priority',
        'due_date',
        'description',
        'total_items',
        'created_by',
        'product',
        'shade',
        'issued_by',
        'date_issued',
        'dentin_cn',
        'hals_cn',
        'schn_cn',
        'annealing_date',
        'annealing_time',
        'remarks',
        'po_box_no',
        'sw_on',
        'order_details',
        'stockroom_foreman',
        'stockroom_jo',
        'stockroom_set',
        'stockroom_date',
        'stockroom_mould',
        'final_qc_foreman',
        'final_qc_jo',
        'final_qc_set',
        'final_qc_date',
        'final_qc_mould',
        'finishing_foreman',
        'finishing_jo',
        'finishing_set',
        'finishing_date',
        'finishing_mould',
        'teeth_prep_foreman',
        'teeth_prep_jo',
        'teeth_prep_set',
        'teeth_prep_date',
        'teeth_prep_mould',
        'modulation_foreman',
        'modulation_jo',
        'modulation_set',
        'modulation_date',
        'modulation_mould',

        // ✅ Added for Time Calculator
        'fabrication_time',
        'packaging_time',
        'quality_check_time',
        'labeling_time',
        'total_estimated_time',


        'fabrication_time',
        'packaging_time',
        'quality_check_time',
        'labeling_time',
        'total_time_mins',
        'countdown_ends_at',
    ];

    protected $casts = [
        'due_date' => 'datetime',
        'order_details' => 'array',

        // ✅ Added for Time Calculator
        'fabrication_time' => 'integer',
        'packaging_time' => 'integer',
        'quality_check_time' => 'integer',
        'labeling_time' => 'integer',
        'total_estimated_time' => 'integer',
    ];

    public function items()
    {
        return $this->hasMany(JobOrderItem::class);
    }

    public function workTickets()
    {
        return $this->hasMany(WorkTicket::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
