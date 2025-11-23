<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id', 'session_id', 'action', 'resource_type', 'resource_id',
        'old_values', 'new_values', 'ip_address', 'user_agent', 'url',
        'method', 'status_code', 'execution_time', 'risk_level',
        'description', 'metadata'
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'metadata' => 'array',
        'execution_time' => 'decimal:3'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function resource()
    {
        return $this->morphTo('resource', 'resource_type', 'resource_id');
    }

    // Scopes
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByAction($query, $action)
    {
        return $query->where('action', $action);
    }

    public function scopeByResource($query, $type, $id = null)
    {
        $query = $query->where('resource_type', $type);
        if ($id) {
            $query->where('resource_id', $id);
        }
        return $query;
    }

    public function scopeHighRisk($query)
    {
        return $query->whereIn('risk_level', ['HIGH', 'CRITICAL']);
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    // Helper methods for UI
    public function getActionBadgeClass()
    {
        return match($this->action) {
            'LOGIN' => 'success',
            'LOGOUT' => 'warning',
            'CREATE' => 'primary',
            'UPDATE' => 'info',
            'DELETE' => 'danger',
            'VIEW' => 'secondary',
            default => 'light'
        };
    }

    public function getRiskBadgeClass()
    {
        return match($this->risk_level) {
            'LOW' => 'success',
            'MEDIUM' => 'warning',
            'HIGH' => 'danger',
            'CRITICAL' => 'dark',
            default => 'light'
        };
    }
}