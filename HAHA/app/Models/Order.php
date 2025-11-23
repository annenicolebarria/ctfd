<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $fillable = [
        'product_id',
        'user_id',
        'order_quantity',
        'order_price',
        'order_total_amount',
        'order_payment_method',
        'user_rating',
        'transaction_code',
        'order_status',

        // ✅ Return & Refund System
        'return_status',
        'return_reason',
        'return_requested_at',
        'return_processed_at',
        'return_processed_by',
        'return_media',
        'refund_status',
        'refund_reason',
        'refund_media',
        'refund_processed_at',
        'refund_processed_by',

        // Cancel & QC
        'cancel_media',
        'cancellation_reason',
        'cancellation_category',

        // Product Specs
        'tooth_type',
        'tooth_shade',
        'jaw_side',
        'tooth_size',
        'additional_notes',

        // Courier
        'courier',
        'courier_admin_id',

        // Tracking timestamps
        'processed_at',
        'to_deliver_at',
        'shipped_out_at',
        'delivered_at',
        'paid_at',
        'completed_at',
    ];


    protected $casts = [
        'return_requested_at' => 'datetime',
        'return_processed_at' => 'datetime',
        'return_media' => 'array',
        'cancel_media' => 'array',

        // ✅ Refund Fields
        'refund_media' => 'array',
        'refund_processed_at' => 'datetime',

        // Tracking
        'processed_at' => 'datetime',
        'to_deliver_at' => 'datetime',
        'shipped_out_at' => 'datetime',
        'delivered_at' => 'datetime',
        'paid_at' => 'datetime',
        'completed_at' => 'datetime',
    ];


    protected static function boot()
    {
        parent::boot();

        static::created(function ($order) {
            $order->createSalesHistory();
        });

        static::updated(function ($order) {
            if ($order->isDirty('order_status')) {
                $salesHistory = $order->salesHistory;
                if ($salesHistory) {
                    $salesHistory->status = $order->order_status;
                    $salesHistory->save();
                }
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function salesHistory()
    {
        return $this->hasOne(SalesHistory::class, 'order_id');
    }

    public function testimony()
    {
        return $this->hasOne(Testimony::class);
    }

    public function courierAdmin()
    {
        return $this->belongsTo(User::class, 'courier_admin_id');
    }

    public function qualityControlIssues()
    {
        return $this->hasMany(QualityControlIssue::class);
    }

    public function createSalesHistory()
    {
        if ($this->salesHistory) {
            return $this->salesHistory;
        }

        $salesHistory = SalesHistory::create([
            'user_id' => $this->user_id,
            'order_id' => $this->id,
            'sof_number' => (new SalesHistory)->generateSofNumber(),
            'total_amount' => $this->order_total_amount,
            'payment_method' => $this->order_payment_method,
            'status' => $this->order_status
        ]);

        SalesOrderForm::create([
            'sales_history_id' => $salesHistory->id,
            'product_id' => $this->product_id,
            'quantity' => $this->order_quantity,
            'unit_price' => $this->order_price,
            'total_price' => $this->order_total_amount
        ]);

        return $salesHistory;
    }
}
