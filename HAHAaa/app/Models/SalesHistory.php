<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_id',
        'sof_number',
        'total_amount',
        'payment_method',
        'status',
        'notes'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function salesOrderForms()
    {
        return $this->hasMany(SalesOrderForm::class);
    }

    public function generateSofNumber()
    {
        $prefix = 'SOF';
        $date = now()->format('Ymd');
        $lastSof = self::where('sof_number', 'like', $prefix . $date . '%')
            ->orderBy('sof_number', 'desc')
            ->first();

        if ($lastSof) {
            $sequence = (int)substr($lastSof->sof_number, -4) + 1;
        } else {
            $sequence = 1;
        }

        return $prefix . $date . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }
}
