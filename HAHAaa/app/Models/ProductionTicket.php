<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionTicket extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'shade',
        'issued_by',
        'date_issued',
        'mould_no',
        'order_qty',
        'remarks',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function steps()
    {
        return $this->hasMany(ProductionTicketStep::class);
    }

    // ✅ Add this
    public function jobOrder()
    {
        return $this->hasOne(JobOrder::class, 'production_ticket_id');
    }
}
