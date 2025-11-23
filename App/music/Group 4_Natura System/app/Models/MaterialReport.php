<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class MaterialReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_number',
        'raw_material_id',
        'current_stock',
        'minimum_required',
        'shortage_amount',
        'status',
        'priority',
        'generated_by',
        'resolved_at',
        'notes'
    ];

    protected $casts = [
        'resolved_at' => 'datetime'
    ];

    public function rawMaterial()
    {
        return $this->belongsTo(RawMaterial::class);
    }

    public function generator()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    public static function generateReportNumber()
    {
        $today = date('Ymd');
        $prefix = 'MR-' . $today . '-';
        
        // Get the highest number for today
        $lastReport = self::where('report_number', 'like', $prefix . '%')
            ->orderBy('report_number', 'desc')
            ->first();
        
        if ($lastReport) {
            // Extract the number part and increment
            $lastNumber = (int) substr($lastReport->report_number, strlen($prefix));
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }
        
        return $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public function markAsResolved($notes = null)
    {
        $this->status = 'resolved';
        $this->resolved_at = now();
        if ($notes) {
            $this->notes = $notes;
        }
        return $this->save();
    }

    public function markAsInProgress()
    {
        $this->status = 'in_progress';
        return $this->save();
    }

    public function markAsCancelled($notes = null)
    {
        $this->status = 'cancelled';
        $this->resolved_at = now();
        if ($notes) {
            $this->notes = $notes;
        }
        return $this->save();
    }

    public function getStatusColorAttribute()
    {
        return [
            'pending' => 'warning',
            'in_progress' => 'info',
            'resolved' => 'success',
            'cancelled' => 'danger'
        ][$this->status] ?? 'secondary';
    }

    public function getPriorityColorAttribute()
    {
        return [
            'low' => 'success',
            'medium' => 'warning',
            'high' => 'danger',
            'urgent' => 'dark'
        ][$this->priority] ?? 'secondary';
    }

    public function getFormattedCreatedAtAttribute()
    {
        return $this->created_at->format('M d, Y H:i:s');
    }

    public function getFormattedResolvedAtAttribute()
    {
        return $this->resolved_at ? $this->resolved_at->format('M d, Y H:i:s') : 'Not resolved';
    }

    public function getShortagePercentageAttribute()
    {
        if ($this->minimum_required <= 0) {
            return 0;
        }
        return round(($this->shortage_amount / $this->minimum_required) * 100, 2);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeResolved($query)
    {
        return $query->where('status', 'resolved');
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeRecentFirst($query)
    {
        return $query->orderBy('created_at', 'desc');
    }
} 