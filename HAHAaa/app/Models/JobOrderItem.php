<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobOrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_order_id',
        'product_id',
        'quantity_required',
        'quantity_in_stock',
        'quantity_missing',
        'status'
    ];

    public function jobOrder()
    {
        return $this->belongsTo(JobOrder::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function workTicket()
    {
        return $this->hasOne(WorkTicket::class);
    }
}
