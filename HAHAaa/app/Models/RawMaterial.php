<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class RawMaterial extends Model
{
    use HasFactory;

    protected $table = 'raw_materials'; // ✅ Force correct table

    protected $fillable = [
        'name',
        'code',
        'category',
        'current_stock',
        'minimum_stock',
        'unit',
        'supplier',
        'last_checked_at',
        'status',
        'is_done',
    ];


    protected $casts = [
        'last_checked_at' => 'datetime',
    ];

    public function materialChecks()
    {
        return $this->hasMany(MaterialCheck::class);
    }

    public function suppliers()
    {
        return $this->belongsToMany(Supplier::class, 'supplier_raw_material')
            ->withPivot(['unit_price', 'unit', 'minimum_order_quantity', 'lead_time_days', 'is_available', 'notes'])
            ->withTimestamps();
    }

    public function availableSuppliers()
    {
        return $this->suppliers()->wherePivot('is_available', true);
    }

    public function purchaseOrderItems()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    public function materialReports()
    {
        return $this->hasMany(MaterialReport::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_raw_materials')
            ->withPivot('quantity_required');
    }

    public function isLowStock()
    {
        return $this->current_stock <= $this->minimum_stock;
    }

    public function updateStock($newStock)
    {
        $oldStock = $this->current_stock;
        $this->current_stock = $newStock;
        $this->last_checked_at = now();
        $this->status = $this->calculateStatus();
        $this->save();

        // Create a material check record
        $this->materialChecks()->create([
            'checked_by' => auth()->id(),
            'previous_stock' => $oldStock,
            'current_stock' => $newStock,
            'status' => $this->determineCheckStatus($newStock),
            'check_date' => now()
        ]);

        // Generate report if stock is low
        if ($this->isLowStock()) {
            $this->generateStockReport();
        }

        return $this;
    }

    public function calculateStatus()
    {
        if ($this->current_stock <= 0) {
            return 'out_of_stock';
        } elseif ($this->current_stock <= $this->minimum_stock) {
            return 'low_stock';
        }
        return 'in_stock';
    }

    private function determineCheckStatus($currentStock)
    {
        if ($currentStock <= 0) {
            return 'critical';
        } elseif ($currentStock <= $this->minimum_stock) {
            return 'low';
        }
        return 'normal';
    }

    public function generateStockReport()
    {
        $maxRetries = 3;
        $retryCount = 0;

        while ($retryCount < $maxRetries) {
            try {
                return $this->materialReports()->create([
                    'report_number' => MaterialReport::generateReportNumber(),
                    'current_stock' => $this->current_stock,
                    'minimum_required' => $this->minimum_stock,
                    'shortage_amount' => max(0, $this->minimum_stock - $this->current_stock),
                    'priority' => $this->calculatePriority(),
                    'generated_by' => auth()->id()
                ]);
            } catch (\Illuminate\Database\QueryException $e) {
                if ($e->getCode() == 23000 && strpos($e->getMessage(), 'UNIQUE constraint failed') !== false) {
                    $retryCount++;
                    if ($retryCount >= $maxRetries) {
                        throw $e;
                    }
                    // Wait a small amount before retrying
                    usleep(100000); // 0.1 second
                } else {
                    throw $e;
                }
            }
        }
    }

    private function calculatePriority()
    {
        if ($this->current_stock <= 0) {
            return 'urgent';
        }

        $shortagePercentage = ($this->minimum_stock - $this->current_stock) / $this->minimum_stock * 100;

        if ($shortagePercentage >= 75) {
            return 'high';
        } elseif ($shortagePercentage >= 50) {
            return 'medium';
        }
        return 'low';
    }

    public function getLastCheckAttribute()
    {
        return $this->last_checked_at ? Carbon::parse($this->last_checked_at)->diffForHumans() : 'Never';
    }

    public function getStockLevelPercentageAttribute()
    {
        if ($this->minimum_stock <= 0) {
            return 100;
        }
        return min(100, ($this->current_stock / $this->minimum_stock) * 100);
    }
}