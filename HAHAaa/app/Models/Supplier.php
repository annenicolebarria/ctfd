<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'company',
        'address',
        'contact_person',
        'is_active',
        'low_stock_threshold',
        'notes'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function stockNotifications()
    {
        return $this->hasMany(StockNotification::class);
    }

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class);
    }

    public function rawMaterials()
    {
        return $this->belongsToMany(RawMaterial::class, 'supplier_raw_material')
                    ->withPivot(['unit_price', 'unit', 'minimum_order_quantity', 'lead_time_days', 'is_available', 'notes'])
                    ->withTimestamps();
    }

    public function availableRawMaterials()
    {
        return $this->rawMaterials()->wherePivot('is_available', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getLowStockRawMaterials()
    {
        return $this->rawMaterials()
            ->wherePivot('is_available', true)
            ->where('current_stock', '<=', 'minimum_stock')
            ->get();
    }
}