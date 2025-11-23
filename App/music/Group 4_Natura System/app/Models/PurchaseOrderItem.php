<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseOrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_order_id',
        'raw_material_id',
        'item_name',
        'item_code',
        'description',
        'quantity_ordered',
        'quantity_received',
        'unit',
        'unit_price',
        'notes',
    ];

    protected $casts = [
        'quantity_ordered' => 'integer',
        'quantity_received' => 'integer',
        'unit_price' => 'decimal:2',
    ];

    public function purchaseOrder(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function rawMaterial(): BelongsTo
    {
        return $this->belongsTo(RawMaterial::class);
    }

    public function getTotalPriceAttribute()
    {
        return $this->quantity_ordered * $this->unit_price;
    }

    public function getQuantityPendingAttribute()
    {
        return $this->quantity_ordered - $this->quantity_received;
    }

    public function getCompletionPercentageAttribute()
    {
        if ($this->quantity_ordered == 0) return 0;
        return ($this->quantity_received / $this->quantity_ordered) * 100;
    }

    public function isFullyReceived()
    {
        return $this->quantity_received >= $this->quantity_ordered;
    }

    public function isPartiallyReceived()
    {
        return $this->quantity_received > 0 && $this->quantity_received < $this->quantity_ordered;
    }

    public function isNotReceived()
    {
        return $this->quantity_received == 0;
    }

    public function updateReceivedQuantity($quantity)
    {
        $this->quantity_received = min($quantity, $this->quantity_ordered);
        $this->save();
        
        // Update purchase order status if needed
        $this->updatePurchaseOrderStatus();
    }

    private function updatePurchaseOrderStatus()
    {
        $purchaseOrder = $this->purchaseOrder;
        
        if ($purchaseOrder->status === 'confirmed') {
            $allItemsReceived = $purchaseOrder->items->every(function ($item) {
                return $item->isFullyReceived();
            });
            
            $someItemsReceived = $purchaseOrder->items->some(function ($item) {
                return $item->isPartiallyReceived() || $item->isFullyReceived();
            });
            
            if ($allItemsReceived) {
                $purchaseOrder->markAsCompleted();
            } elseif ($someItemsReceived) {
                $purchaseOrder->update(['status' => 'partially_received']);
            }
        }
    }
}