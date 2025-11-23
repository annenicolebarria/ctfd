<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkTicket extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_order_id',
        'job_order_item_id',
        'ticket_number',
        'status',
        'priority',
        'quantity_to_produce',
        'assigned_to',
        'start_date',
        'completion_date',
        'notes'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'completion_date' => 'datetime',
    ];

    public function jobOrder()
    {
        return $this->belongsTo(JobOrder::class);
    }

    public function jobOrderItem()
    {
        return $this->belongsTo(JobOrderItem::class);
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
