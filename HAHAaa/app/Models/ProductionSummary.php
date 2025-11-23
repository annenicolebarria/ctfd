<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionSummary extends Model
{
    protected $fillable = [
        'source_type',
        'source_id',
        'name',
        'category',
        'status',
        'quantity',
        'revenue',
        'notes',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}



