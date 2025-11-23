<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class MaterialCheck extends Model
{
    use HasFactory;

    protected $fillable = [
        'raw_material_id',
        'checked_by',
        'previous_stock',
        'current_stock',
        'status',
        'notes',
        'check_date'
    ];

    protected $casts = [
        'check_date' => 'datetime'
    ];

    public function rawMaterial()
    {
        return $this->belongsTo(RawMaterial::class);
    }

    public function checker()
    {
        return $this->belongsTo(User::class, 'checked_by');
    }

    public function getStockDifferenceAttribute()
    {
        return $this->current_stock - $this->previous_stock;
    }

    public function getStockChangePercentageAttribute()
    {
        if ($this->previous_stock <= 0) {
            return $this->current_stock > 0 ? 100 : 0;
        }
        return round(($this->stock_difference / $this->previous_stock) * 100, 2);
    }

    public function getFormattedCheckDateAttribute()
    {
        return $this->check_date->format('M d, Y H:i:s');
    }

    public function getStatusColorAttribute()
    {
        return [
            'normal' => 'success',
            'low' => 'warning',
            'critical' => 'danger'
        ][$this->status] ?? 'secondary';
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('check_date', 'desc');
    }

    public function scopeWithinDays($query, $days)
    {
        return $query->where('check_date', '>=', now()->subDays($days));
    }
} 