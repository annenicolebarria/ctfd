<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesOrderForm extends Model
{
    use HasFactory;

    protected $fillable = [
        'sales_history_id',
        'product_id',
        'quantity',
        'unit_price',
        'total_price'
    ];

    public function salesHistory()
    {
        return $this->belongsTo(SalesHistory::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
