<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinishedGoodsHistory extends Model
{
    use HasFactory;

    // ✅ make sure this matches your table name in the database
    protected $table = 'finished_goods_history';

    protected $fillable = [
        'order_code',
        'product',
        'stock',
        'ordered_qty',
        'status',
        'generated_at',
    ];
}
