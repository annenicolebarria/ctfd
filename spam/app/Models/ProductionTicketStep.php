<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionTicketStep extends Model
{
    use HasFactory;

    protected $fillable = [
        'production_ticket_id',
        'step_name',
        'good_pieces',
        'reject_pieces',
        'operator_name',
        'date',
        'remarks',
    ];

    public function ticket()
    {
        return $this->belongsTo(ProductionTicket::class, 'production_ticket_id');
    }
} 