<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\StockNotification;
use App\Mail\LowStockNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class StockMonitoringService
{
    /**
     * Check all products for low stock and send notifications
     */
    public function checkLowStockProducts()
    {
        $lowStockProducts = Product::with('supplier')
            ->whereHas('supplier')
            ->where('product_stock', '<=', 10)
            ->get();

        foreach ($lowStockProducts as $product) {
            $this->sendLowStockNotification($product);
        }

        return $lowStockProducts->count();
    }

    /**
     * Send low stock notification to supplier
     */
    public function sendLowStockNotification(Product $product)
    {
        if (!$product->supplier) {
            Log::warning("Product {$product->product_name} has no supplier assigned");
            return false;
        }

        // Check if we've already sent a notification recently (within 24 hours)
        $recentNotification = StockNotification::where('product_id', $product->id)
            ->where('supplier_id', $product->supplier_id)
            ->where('created_at', '>=', now()->subHours(24))
            ->first();

        if ($recentNotification) {
            Log::info("Recent notification already sent for product {$product->product_name}");
            return false;
        }

        try {
            $thresholdStock = $product->supplier->low_stock_threshold ?? 10;
            $currentStock = (int) $product->product_stock;

            // Check if mail is configured
            $mailConfigured = $this->isMailConfigured();
            
            if (!$mailConfigured) {
                Log::warning("Mail not configured. Creating notification record only.");
                
                // Create notification record with pending status
                $notification = StockNotification::create([
                    'supplier_id' => $product->supplier_id,
                    'product_id' => $product->id,
                    'current_stock' => $currentStock,
                    'threshold_stock' => $thresholdStock,
                    'status' => 'pending',
                    'sent_at' => now(),
                    'email_content' => "Low stock alert for {$product->product_name} - Mail not configured"
                ]);
                
                return true;
            }

            // Create notification record with sent status
            $notification = StockNotification::create([
                'supplier_id' => $product->supplier_id,
                'product_id' => $product->id,
                'current_stock' => $currentStock,
                'threshold_stock' => $thresholdStock,
                'status' => 'sent',
                'sent_at' => now(),
                'email_content' => "Low stock alert for {$product->product_name}"
            ]);

            // Send email
            Mail::to($product->supplier->email)->send(
                new LowStockNotification($product, $product->supplier, $currentStock, $thresholdStock)
            );

            // Update status to delivered
            $notification->update(['status' => 'delivered', 'delivered_at' => now()]);

            Log::info("Low stock notification sent for product {$product->product_name} to supplier {$product->supplier->email}");

            return true;
        } catch (\Exception $e) {
            Log::error("Failed to send low stock notification: " . $e->getMessage());
            
            // Update notification status to failed
            if (isset($notification)) {
                $notification->update(['status' => 'failed']);
            }
            
            return false;
        }
    }

    /**
     * Check specific product for low stock
     */
    public function checkProductStock(Product $product)
    {
        if (!$product->supplier) {
            return false;
        }

        $thresholdStock = $product->supplier->low_stock_threshold ?? 10;
        $currentStock = (int) $product->product_stock;

        if ($currentStock <= $thresholdStock) {
            return $this->sendLowStockNotification($product);
        }

        return false;
    }

    /**
     * Get low stock products for a specific supplier
     */
    public function getLowStockProductsForSupplier(Supplier $supplier)
    {
        return Product::where('supplier_id', $supplier->id)
            ->where('product_stock', '<=', $supplier->low_stock_threshold)
            ->get();
    }

    /**
     * Check if mail is properly configured
     */
    private function isMailConfigured()
    {
        $mailDriver = config('mail.default');
        $mailHost = config('mail.mailers.smtp.host');
        $mailPort = config('mail.mailers.smtp.port');
        $mailUsername = config('mail.mailers.smtp.username');
        
        // Check if mail is configured (not using log or array driver)
        if (in_array($mailDriver, ['log', 'array'])) {
            return false;
        }
        
        // Check if SMTP settings are configured
        if ($mailDriver === 'smtp') {
            return !empty($mailHost) && !empty($mailPort) && !empty($mailUsername);
        }
        
        return true; // For other drivers like mailgun, ses, etc.
    }

    /**
     * Send manual notification for a specific product
     * This bypasses the 24-hour cooldown for manual notifications
     */
    public function sendManualNotification(Product $product)
    {
        if (!$product->supplier) {
            Log::warning("Cannot send manual notification: Product {$product->product_name} has no supplier");
            return false;
        }

        try {
            $thresholdStock = $product->supplier->low_stock_threshold ?? 10;
            $currentStock = (int) $product->product_stock;

            // Check if mail is configured
            $mailConfigured = $this->isMailConfigured();
            
            if (!$mailConfigured) {
                Log::warning("Mail not configured. Creating manual notification record only.");
                
                // Create notification record with pending status
                $notification = StockNotification::create([
                    'supplier_id' => $product->supplier_id,
                    'product_id' => $product->id,
                    'current_stock' => $currentStock,
                    'threshold_stock' => $thresholdStock,
                    'status' => 'pending',
                    'sent_at' => now(),
                    'email_content' => "Manual low stock alert for {$product->product_name} - Mail not configured"
                ]);
                
                return true;
            }

            // Create notification record with sent status
            $notification = StockNotification::create([
                'supplier_id' => $product->supplier_id,
                'product_id' => $product->id,
                'current_stock' => $currentStock,
                'threshold_stock' => $thresholdStock,
                'status' => 'sent',
                'sent_at' => now(),
                'email_content' => "Manual low stock alert for {$product->product_name}"
            ]);

            // Send email
            Mail::to($product->supplier->email)->send(
                new LowStockNotification($product, $product->supplier, $currentStock, $thresholdStock)
            );

            // Update status to delivered
            $notification->update(['status' => 'delivered', 'delivered_at' => now()]);

            Log::info("Manual low stock notification sent for product {$product->product_name} to supplier {$product->supplier->email}");

            return true;
        } catch (\Exception $e) {
            Log::error("Failed to send manual low stock notification: " . $e->getMessage());
            
            // Update notification status to failed
            if (isset($notification)) {
                $notification->update(['status' => 'failed']);
            }
            
            return false;
        }
    }

    /**
     * Send bulk manual notifications for multiple products
     */
    public function sendBulkManualNotifications(array $productIds)
    {
        $successCount = 0;
        $errorCount = 0;
        $results = [];

        foreach ($productIds as $productId) {
            try {
                $product = Product::with('supplier')->find($productId);
                
                if ($product && $product->supplier) {
                    $result = $this->sendManualNotification($product);
                    if ($result) {
                        $successCount++;
                        $results[] = [
                            'product_id' => $productId,
                            'product_name' => $product->product_name,
                            'supplier_name' => $product->supplier->name,
                            'status' => 'success'
                        ];
                    } else {
                        $errorCount++;
                        $results[] = [
                            'product_id' => $productId,
                            'product_name' => $product->product_name,
                            'supplier_name' => $product->supplier->name,
                            'status' => 'failed'
                        ];
                    }
                } else {
                    $errorCount++;
                    $results[] = [
                        'product_id' => $productId,
                        'product_name' => 'Unknown',
                        'supplier_name' => 'No Supplier',
                        'status' => 'failed'
                    ];
                }
            } catch (\Exception $e) {
                $errorCount++;
                Log::error("Bulk manual notification failed for product {$productId}: " . $e->getMessage());
                $results[] = [
                    'product_id' => $productId,
                    'product_name' => 'Unknown',
                    'supplier_name' => 'No Supplier',
                    'status' => 'failed'
                ];
            }
        }

        return [
            'success_count' => $successCount,
            'error_count' => $errorCount,
            'total' => count($productIds),
            'results' => $results
        ];
    }
}
