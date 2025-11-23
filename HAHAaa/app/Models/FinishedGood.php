<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinishedGood extends Model
{
    protected $table = 'finished_goods'; // Change if your table name is different
    protected $fillable = ['order_code', 'product', 'stock', 'ordered_qty', 'status', 'generated_at'];
}
