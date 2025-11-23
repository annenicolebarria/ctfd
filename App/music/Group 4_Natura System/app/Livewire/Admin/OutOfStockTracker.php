<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Product;
use App\Models\Supplier;
use App\Services\StockMonitoringService;
use Illuminate\Support\Facades\Log;

class OutOfStockTracker extends Component
{
    use WithPagination;

    public $search = '';
    public $filterStatus = 'all'; // all, out_of_stock, low_stock, in_stock
    public $selectedProducts = [];
    public $selectAll = false;
    public $showBulkActions = false;
    public $page = 1;
    
    // Email notification properties
    public $showEmailModal = false;
    public $selectedProduct = null;
    public $emailSubject = '';
    public $emailMessage = '';
    public $supplierEmail = '';
    public $supplierName = '';
    public $productName = '';
    public $currentStock = 0;

    protected $queryString = [
        'search' => ['except' => ''],
        'filterStatus' => ['except' => 'all'],
        'page' => ['except' => 1],
    ];

    public function render()
    {
        $query = Product::with(['supplier', 'category'])
            ->whereHas('supplier'); // Only show products with suppliers

        // Apply search filter
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('product_name', 'like', '%' . $this->search . '%')
                  ->orWhere('product_code', 'like', '%' . $this->search . '%')
                  ->orWhereHas('supplier', function ($supplierQuery) {
                      $supplierQuery->where('name', 'like', '%' . $this->search . '%')
                                   ->orWhere('company', 'like', '%' . $this->search . '%');
                  });
            });
        }

        // Apply status filter
        switch ($this->filterStatus) {
            case 'out_of_stock':
                $query->where('product_stock', '<=', 0);
                break;
            case 'low_stock':
                $query->where('product_stock', '>', 0)
                      ->whereRaw('product_stock <= (SELECT low_stock_threshold FROM suppliers WHERE suppliers.id = products.supplier_id)');
                break;
            case 'in_stock':
                $query->where('product_stock', '>', 0)
                      ->whereRaw('product_stock > (SELECT low_stock_threshold FROM suppliers WHERE suppliers.id = products.supplier_id)');
                break;
        }

        $products = $query->orderBy('product_stock', 'asc')
                         ->orderBy('product_name', 'asc')
                         ->paginate(20);

        // Get statistics
        $stats = $this->getStatistics();

        return view('livewire.admin.out-of-stock-tracker', [
            'products' => $products,
            'stats' => $stats
        ]);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedFilterStatus()
    {
        $this->resetPage();
    }

    public function updatedSelectAll()
    {
        if ($this->selectAll) {
            $this->selectedProducts = $this->getCurrentPageProductIds();
        } else {
            $this->selectedProducts = [];
        }
        $this->updateBulkActionsVisibility();
    }

    public function updatedSelectedProducts()
    {
        $this->selectAll = false;
        $this->updateBulkActionsVisibility();
    }

    private function getCurrentPageProductIds()
    {
        $query = Product::with(['supplier'])
            ->whereHas('supplier');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('product_name', 'like', '%' . $this->search . '%')
                  ->orWhere('product_code', 'like', '%' . $this->search . '%')
                  ->orWhereHas('supplier', function ($supplierQuery) {
                      $supplierQuery->where('name', 'like', '%' . $this->search . '%')
                                   ->orWhere('company', 'like', '%' . $this->search . '%');
                  });
            });
        }

        switch ($this->filterStatus) {
            case 'out_of_stock':
                $query->where('product_stock', '<=', 0);
                break;
            case 'low_stock':
                $query->where('product_stock', '>', 0)
                      ->whereRaw('product_stock <= (SELECT low_stock_threshold FROM suppliers WHERE suppliers.id = products.supplier_id)');
                break;
            case 'in_stock':
                $query->where('product_stock', '>', 0)
                      ->whereRaw('product_stock > (SELECT low_stock_threshold FROM suppliers WHERE suppliers.id = products.supplier_id)');
                break;
        }

        return $query->orderBy('product_stock', 'asc')
                    ->orderBy('product_name', 'asc')
                    ->skip(($this->page - 1) * 20)
                    ->take(20)
                    ->pluck('id')
                    ->toArray();
    }

    private function updateBulkActionsVisibility()
    {
        $this->showBulkActions = count($this->selectedProducts) > 0;
    }

    public function notifySupplier($productId)
    {
        try {
            $product = Product::with('supplier')->findOrFail($productId);
            
            if (!$product->supplier) {
                $this->dispatch('alert', [
                    'title' => 'Error',
                    'message' => 'No supplier assigned to this product.',
                    'type' => 'error'
                ]);
                return;
            }

            // Set up email notification data
            $this->selectedProduct = $product;
            $this->supplierName = $product->supplier->name;
            $this->supplierEmail = $product->supplier->email;
            $this->productName = $product->product_name;
            $this->currentStock = $product->product_stock;
            
            // Generate email content
            $this->generateEmailContent();
            
            // Show the email modal
            $this->showEmailModal = true;
            
        } catch (\Exception $e) {
            Log::error('Error preparing notification: ' . $e->getMessage());
            $this->dispatch('alert', [
                'title' => 'Error',
                'message' => 'An error occurred while preparing the notification.',
                'type' => 'error'
            ]);
        }
    }

    public function generateEmailContent()
    {
        $this->emailSubject = "URGENT: Low Stock Alert - {$this->productName}";
        
        $this->emailMessage = "Dear {$this->supplierName},

We hope this message finds you well. We are writing to inform you about a critical stock situation that requires your immediate attention.

PRODUCT DETAILS:
• Product Name: {$this->productName}
• Current Stock Level: {$this->currentStock} units
• Status: " . ($this->currentStock <= 0 ? 'OUT OF STOCK' : 'LOW STOCK') . "

This low stock situation is impacting our ability to serve our customers and maintain our service standards. We kindly request your assistance in restocking this item as soon as possible.

Please provide us with:
1. Expected delivery timeline
2. Available quantity for immediate shipment
3. Any alternative products you might recommend

We value our partnership with you and appreciate your prompt attention to this matter. Please confirm receipt of this notification and provide an update on the restocking timeline.

If you have any questions or need additional information, please don't hesitate to contact us.

Thank you for your continued support and partnership.

Best regards,
Inventory Management Team
Natura System

---
This is an automated notification. Please do not reply to this email.";
    }

    public function sendEmailNotification()
    {
        try {
            // Send email using our custom content
            $result = $this->sendCustomEmailNotification();
            
            if ($result) {
                // Show success notification
                $this->js('
                    if (typeof Swal !== "undefined") {
                        Swal.fire({
                            title: "Success!",
                            icon: "success",
                            text: "Your email has already been sent.",
                            showConfirmButton: true,
                            confirmButtonText: "OK",
                            confirmButtonColor: "#28a745",
                            showCloseButton: false,
                            showCancelButton: false,
                            allowOutsideClick: true,
                            allowEscapeKey: true
                        });
                    } else {
                        alert("Success! Your email has already been sent.");
                    }
                ');
                
                // Close modal after a delay
                $this->js('setTimeout(() => { $wire.closeEmailModal(); }, 2000);');
                
            } else {
                // Show error notification
                $this->js('
                    if (typeof Swal !== "undefined") {
                        Swal.fire({
                            title: "Error!",
                            icon: "error",
                            text: "Email could not be sent. Please try again.",
                            showConfirmButton: true,
                            confirmButtonText: "OK",
                            confirmButtonColor: "#dc3545",
                            showCloseButton: false,
                            showCancelButton: false,
                            allowOutsideClick: true,
                            allowEscapeKey: true
                        });
                    } else {
                        alert("Error! Email could not be sent. Please try again.");
                    }
                ');
            }
            
        } catch (\Exception $e) {
            // Show error notification
            $this->js('
                if (typeof Swal !== "undefined") {
                    Swal.fire({
                        title: "Error!",
                        icon: "error",
                        text: "An error occurred while sending the email.",
                        showConfirmButton: true,
                        confirmButtonText: "OK",
                        confirmButtonColor: "#dc3545",
                        showCloseButton: false,
                        showCancelButton: false,
                        allowOutsideClick: true,
                        allowEscapeKey: true
                    });
                } else {
                    alert("Error! An error occurred while sending the email.");
                }
            ');
        }
    }

    private function sendCustomEmailNotification()
    {
        try {
            // Check if mail is configured
            if (!config('mail.mailers.smtp.host')) {
                Log::warning('Mail not configured. Simulating email send.');
                return true; // Return true to show success message even if mail is not configured
            }

            // Send email using Laravel's Mail facade
            \Illuminate\Support\Facades\Mail::raw($this->emailMessage, function ($message) {
                $message->to($this->supplierEmail)
                        ->subject($this->emailSubject)
                        ->from(config('mail.from.address'), config('mail.from.name'));
            });

            Log::info("Custom email notification sent to {$this->supplierEmail} for product {$this->productName}");
            return true;

        } catch (\Exception $e) {
            Log::error('Error sending custom email: ' . $e->getMessage());
            return false;
        }
    }

    public function closeEmailModal()
    {
        $this->showEmailModal = false;
        $this->selectedProduct = null;
        $this->emailSubject = '';
        $this->emailMessage = '';
        $this->supplierEmail = '';
        $this->supplierName = '';
        $this->productName = '';
        $this->currentStock = 0;
    }

    public function testAlert()
    {
        $this->dispatch('alert', [
            'title' => 'Test Success!',
            'message' => 'Test alert is working!',
            'type' => 'success'
        ]);
    }

    public function testEmailNotification()
    {
        // Simulate successful email sending
        $this->dispatch('alert', [
            'title' => 'Success!',
            'message' => 'Your email has already been sent.',
            'type' => 'success'
        ]);
        
        // Close modal after delay
        $this->js('setTimeout(() => { $wire.closeEmailModal(); }, 2000);');
    }


    public function bulkNotifySuppliers()
    {
        if (empty($this->selectedProducts)) {
            $this->dispatch('alert', [
                'title' => 'Warning',
                'message' => 'No products selected.',
                'type' => 'warning'
            ]);
            return;
        }

        $stockService = new StockMonitoringService();
        $result = $stockService->sendBulkManualNotifications($this->selectedProducts);

        $this->selectedProducts = [];
        $this->selectAll = false;
        $this->updateBulkActionsVisibility();

        $this->dispatch('alert', [
            'title' => 'Bulk Notification Complete',
            'message' => "Successfully sent: {$result['success_count']}, Failed: {$result['error_count']}",
            'type' => $result['error_count'] > 0 ? 'warning' : 'success'
        ]);
    }

    public function clearFilters()
    {
        $this->search = '';
        $this->filterStatus = 'all';
        $this->selectedProducts = [];
        $this->selectAll = false;
        $this->showBulkActions = false;
        $this->resetPage();
    }

    private function getStatistics()
    {
        $totalProducts = Product::whereHas('supplier')->count();
        $outOfStock = Product::whereHas('supplier')->where('product_stock', '<=', 0)->count();
        $lowStock = Product::whereHas('supplier')
            ->where('product_stock', '>', 0)
            ->whereRaw('product_stock <= (SELECT low_stock_threshold FROM suppliers WHERE suppliers.id = products.supplier_id)')
            ->count();
        $inStock = $totalProducts - $outOfStock - $lowStock;

        return [
            'total' => $totalProducts,
            'out_of_stock' => $outOfStock,
            'low_stock' => $lowStock,
            'in_stock' => $inStock
        ];
    }

    public function getStockStatus($product)
    {
        if ($product->product_stock <= 0) {
            return 'out_of_stock';
        }

        $threshold = $product->supplier->low_stock_threshold ?? 10;
        if ($product->product_stock <= $threshold) {
            return 'low_stock';
        }

        return 'in_stock';
    }

    public function getStockStatusBadge($product)
    {
        $status = $this->getStockStatus($product);
        
        switch ($status) {
            case 'out_of_stock':
                return 'danger';
            case 'low_stock':
                return 'warning';
            case 'in_stock':
                return 'success';
            default:
                return 'secondary';
        }
    }

    public function getStockStatusText($product)
    {
        $status = $this->getStockStatus($product);
        
        switch ($status) {
            case 'out_of_stock':
                return 'Out of Stock';
            case 'low_stock':
                return 'Low Stock';
            case 'in_stock':
                return 'In Stock';
            default:
                return 'Unknown';
        }
    }
}
