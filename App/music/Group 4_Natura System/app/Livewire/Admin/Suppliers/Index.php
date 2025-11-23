<?php

namespace App\Livewire\Admin\Suppliers;

use App\Models\Supplier;
use App\Models\PurchaseOrder;
use App\Models\RawMaterial;
use App\Services\StockMonitoringService;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    #[Title('Suppliers')]

    public $showCreateModal = false;
    public $showEditModal = false;
    public $showDeleteModal = false;
    public $showDetailsModal = false;
    public $showBulkModal = false;
    public $selectedSupplier = null;
    public $search = '';
    public $perPage = 10;
    public $selectedSuppliers = [];
    public $selectAll = false;
    public $showBulkActions = false;
    public $filterStatus = 'all'; // all, active, inactive

    // Form fields
    public $name;
    public $email;
    public $phone;
    public $company;
    public $address;
    public $contact_person;
    public $is_active = true;
    public $low_stock_threshold = 10;
    public $notes;

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'nullable|string|max:20',
        'company' => 'nullable|string|max:255',
        'address' => 'nullable|string',
        'contact_person' => 'nullable|string|max:255',
        'is_active' => 'boolean',
        'low_stock_threshold' => 'required|integer|min:1',
        'notes' => 'nullable|string',
    ];

    public function mount()
    {
        \Log::info('Suppliers component mounted');
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showCreateModal = true;
    }

    public function openEditModal($supplierId)
    {
        $supplier = Supplier::findOrFail($supplierId);
        $this->selectedSupplier = $supplier;
        $this->name = $supplier->name;
        $this->email = $supplier->email;
        $this->phone = $supplier->phone;
        $this->company = $supplier->company;
        $this->address = $supplier->address;
        $this->contact_person = $supplier->contact_person;
        $this->is_active = $supplier->is_active;
        $this->low_stock_threshold = $supplier->low_stock_threshold;
        $this->notes = $supplier->notes;
        $this->showEditModal = true;
    }

    public function openDeleteModal($supplierId)
    {
        $this->selectedSupplier = Supplier::findOrFail($supplierId);
        $this->showDeleteModal = true;
    }

    public function closeModals()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->showDeleteModal = false;
        $this->showDetailsModal = false;
        $this->showBulkModal = false;
        $this->selectedSupplier = null;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->name = '';
        $this->email = '';
        $this->phone = '';
        $this->company = '';
        $this->address = '';
        $this->contact_person = '';
        $this->is_active = true;
        $this->low_stock_threshold = 10;
        $this->notes = '';
    }

    public function createSupplier()
    {
        $this->validate();

        Supplier::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'company' => $this->company,
            'address' => $this->address,
            'contact_person' => $this->contact_person,
            'is_active' => $this->is_active,
            'low_stock_threshold' => $this->low_stock_threshold,
            'notes' => $this->notes,
        ]);

        $this->dispatch('alert', [
            'type' => 'success',
            'title' => 'Success',
            'message' => 'Supplier created successfully!'
        ]);

        $this->closeModals();
    }

    public function updateSupplier()
    {
        $this->validate();

        $this->selectedSupplier->update([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'company' => $this->company,
            'address' => $this->address,
            'contact_person' => $this->contact_person,
            'is_active' => $this->is_active,
            'low_stock_threshold' => $this->low_stock_threshold,
            'notes' => $this->notes,
        ]);

        $this->dispatch('alert', [
            'type' => 'success',
            'title' => 'Success',
            'message' => 'Supplier updated successfully!'
        ]);

        $this->closeModals();
    }

    public function deleteSupplier()
    {
        if ($this->selectedSupplier) {
            $this->selectedSupplier->delete();
            
            $this->dispatch('alert', [
                'type' => 'success',
                'title' => 'Success',
                'message' => 'Supplier deleted successfully!'
            ]);
        }

        $this->closeModals();
    }

    public function viewSupplier($supplierId)
    {
        $supplier = Supplier::with('products')->findOrFail($supplierId);
        
        $this->dispatch('alert', [
            'type' => 'info',
            'title' => 'Supplier Details',
            'message' => "Name: {$supplier->name}\nEmail: {$supplier->email}\nCompany: " . ($supplier->company ?? 'N/A') . "\nContact: " . ($supplier->contact_person ?? 'N/A') . "\nPhone: " . ($supplier->phone ?? 'N/A') . "\nProducts: {$supplier->products->count()}\nThreshold: {$supplier->low_stock_threshold}\nStatus: " . ($supplier->is_active ? 'Active' : 'Inactive')
        ]);
    }

    public function testNotification($supplierId)
    {
        $supplier = Supplier::findOrFail($supplierId);
        $stockService = new StockMonitoringService();
        
        $lowStockProducts = $stockService->getLowStockProductsForSupplier($supplier);
        
        if ($lowStockProducts->count() > 0) {
            foreach ($lowStockProducts as $product) {
                $stockService->sendLowStockNotification($product);
            }
            
            $this->dispatch('alert', [
                'type' => 'success',
                'title' => 'Success',
                'message' => 'Test notifications sent for ' . $lowStockProducts->count() . ' low stock products!'
            ]);
        } else {
            $this->dispatch('alert', [
                'type' => 'info',
                'title' => 'Info',
                'message' => 'No low stock products found for this supplier.'
            ]);
        }
    }

    public function render()
    {
        $query = Supplier::withCount(['products', 'stockNotifications']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%')
                  ->orWhere('company', 'like', '%' . $this->search . '%')
                  ->orWhere('contact_person', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->filterStatus !== 'all') {
            $query->where('is_active', $this->filterStatus === 'active');
        }

        $suppliers = $query->latest()->paginate($this->perPage);

        // Get analytics data
        $analytics = $this->getAnalytics();

        return view('livewire.admin.suppliers.index', [
            'suppliers' => $suppliers,
            'analytics' => $analytics
        ]);
    }

    private function getAnalytics()
    {
        $totalSuppliers = Supplier::count();
        $activeSuppliers = Supplier::where('is_active', true)->count();
        $inactiveSuppliers = Supplier::where('is_active', false)->count();
        
        // Get products with low stock for each supplier
        $lowStockSuppliers = Supplier::whereHas('products', function($query) {
            $query->whereRaw('product_stock <= low_stock_threshold');
        })->count();

        // Get recent notifications
        $recentNotifications = \App\Models\StockNotification::with(['supplier', 'product'])
            ->latest()
            ->limit(10)
            ->get();

        // Get notification statistics
        $notificationStats = [
            'total' => \App\Models\StockNotification::count(),
            'delivered' => \App\Models\StockNotification::where('status', 'delivered')->count(),
            'pending' => \App\Models\StockNotification::where('status', 'pending')->count(),
            'failed' => \App\Models\StockNotification::where('status', 'failed')->count(),
        ];

        // Get top suppliers by product count
        $topSuppliers = Supplier::withCount('products')
            ->orderBy('products_count', 'desc')
            ->limit(5)
            ->get();

        // Get suppliers with most notifications
        $mostNotifiedSuppliers = Supplier::withCount('stockNotifications')
            ->orderBy('stock_notifications_count', 'desc')
            ->limit(5)
            ->get();

        return [
            'total_suppliers' => $totalSuppliers,
            'active_suppliers' => $activeSuppliers,
            'inactive_suppliers' => $inactiveSuppliers,
            'low_stock_suppliers' => $lowStockSuppliers,
            'recent_notifications' => $recentNotifications,
            'notification_stats' => $notificationStats,
            'top_suppliers' => $topSuppliers,
            'most_notified_suppliers' => $mostNotifiedSuppliers,
        ];
    }

    public function openDetailsModal($supplierId)
    {
        $this->selectedSupplier = Supplier::with(['products', 'stockNotifications.product'])
            ->findOrFail($supplierId);
        $this->showDetailsModal = true;
    }

    public function openBulkModal()
    {
        if (empty($this->selectedSuppliers)) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'title' => 'Warning',
                'message' => 'Please select suppliers first.'
            ]);
            return;
        }
        $this->showBulkModal = true;
    }

    public function updatedSelectAll()
    {
        if ($this->selectAll) {
            $this->selectedSuppliers = $this->getCurrentPageSupplierIds();
        } else {
            $this->selectedSuppliers = [];
        }
        $this->updateBulkActionsVisibility();
    }

    public function updatedSelectedSuppliers()
    {
        $this->selectAll = false;
        $this->updateBulkActionsVisibility();
    }

    private function getCurrentPageSupplierIds()
    {
        $query = Supplier::query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%')
                  ->orWhere('company', 'like', '%' . $this->search . '%')
                  ->orWhere('contact_person', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->filterStatus !== 'all') {
            $query->where('is_active', $this->filterStatus === 'active');
        }

        return $query->latest()
                    ->skip(($this->page - 1) * $this->perPage)
                    ->take($this->perPage)
                    ->pluck('id')
                    ->toArray();
    }

    private function updateBulkActionsVisibility()
    {
        $this->showBulkActions = count($this->selectedSuppliers) > 0;
    }

    public function bulkActivate()
    {
        if (empty($this->selectedSuppliers)) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'title' => 'Warning',
                'message' => 'No suppliers selected.'
            ]);
            return;
        }

        $count = Supplier::whereIn('id', $this->selectedSuppliers)
            ->update(['is_active' => true]);

        $this->selectedSuppliers = [];
        $this->selectAll = false;
        $this->updateBulkActionsVisibility();

        $this->dispatch('alert', [
            'type' => 'success',
            'title' => 'Success',
            'message' => "Activated {$count} supplier(s)."
        ]);
    }

    public function bulkDeactivate()
    {
        if (empty($this->selectedSuppliers)) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'title' => 'Warning',
                'message' => 'No suppliers selected.'
            ]);
            return;
        }

        $count = Supplier::whereIn('id', $this->selectedSuppliers)
            ->update(['is_active' => false]);

        $this->selectedSuppliers = [];
        $this->selectAll = false;
        $this->updateBulkActionsVisibility();

        $this->dispatch('alert', [
            'type' => 'success',
            'title' => 'Success',
            'message' => "Deactivated {$count} supplier(s)."
        ]);
    }

    public function bulkDelete()
    {
        if (empty($this->selectedSuppliers)) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'title' => 'Warning',
                'message' => 'No suppliers selected.'
            ]);
            return;
        }

        $count = Supplier::whereIn('id', $this->selectedSuppliers)->delete();

        $this->selectedSuppliers = [];
        $this->selectAll = false;
        $this->updateBulkActionsVisibility();

        $this->dispatch('alert', [
            'type' => 'success',
            'title' => 'Success',
            'message' => "Deleted {$count} supplier(s)."
        ]);
    }

    public function bulkNotify()
    {
        if (empty($this->selectedSuppliers)) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'title' => 'Warning',
                'message' => 'No suppliers selected.'
            ]);
            return;
        }

        $stockService = new StockMonitoringService();
        $successCount = 0;
        $errorCount = 0;

        foreach ($this->selectedSuppliers as $supplierId) {
            $supplier = Supplier::find($supplierId);
            if ($supplier) {
                $lowStockProducts = $stockService->getLowStockProductsForSupplier($supplier);
                foreach ($lowStockProducts as $product) {
                    $result = $stockService->sendManualNotification($product);
                    if ($result) {
                        $successCount++;
                    } else {
                        $errorCount++;
                    }
                }
            }
        }

        $this->selectedSuppliers = [];
        $this->selectAll = false;
        $this->updateBulkActionsVisibility();

        $this->dispatch('alert', [
            'type' => $errorCount > 0 ? 'warning' : 'success',
            'title' => 'Bulk Notification Complete',
            'message' => "Successfully sent: {$successCount}, Failed: {$errorCount}"
        ]);
    }

    public function clearFilters()
    {
        $this->search = '';
        $this->filterStatus = 'all';
        $this->selectedSuppliers = [];
        $this->selectAll = false;
        $this->showBulkActions = false;
        $this->resetPage();
        
        $this->dispatch('alert', [
            'type' => 'info',
            'title' => 'Filters Cleared',
            'message' => 'All filters have been reset to default values.'
        ]);
    }

    public function refreshData()
    {
        $this->resetPage();
        
        $this->dispatch('alert', [
            'type' => 'success',
            'title' => 'Data Refreshed',
            'message' => 'Supplier data has been refreshed successfully.'
        ]);
    }

    public function exportSuppliers()
    {
        $suppliers = Supplier::withCount(['products', 'stockNotifications'])->get();
        
        $csvData = "Name,Email,Company,Contact Person,Phone,Address,Products Count,Notifications Count,Low Stock Threshold,Status,Notes\n";
        
        foreach ($suppliers as $supplier) {
            $csvData .= "\"{$supplier->name}\",\"{$supplier->email}\",\"{$supplier->company}\",\"{$supplier->contact_person}\",\"{$supplier->phone}\",\"{$supplier->address}\",\"{$supplier->products_count}\",\"{$supplier->stock_notifications_count}\",\"{$supplier->low_stock_threshold}\",\"" . ($supplier->is_active ? 'Active' : 'Inactive') . "\",\"{$supplier->notes}\"\n";
        }
        
        $filename = 'suppliers_' . date('Y-m-d_H-i-s') . '.csv';
        
        return response()->streamDownload(function () use ($csvData) {
            echo $csvData;
        }, $filename, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"'
        ]);
    }

    public function generatePurchaseOrders()
    {
        \Log::info('=== GENERATE POs METHOD CALLED ===');
        
        // Try multiple ways to show the alert
        $this->dispatch('alert', [
            'type' => 'info',
            'title' => 'Test',
            'message' => 'Generate POs method is working!'
        ]);

        // Also try session flash
        session()->flash('message', 'Generate POs method is working!');
        
        // Also try a simple JavaScript alert
        $this->js('alert("Generate POs method is working!");');
    }

    public function testGeneratePOs()
    {
        try {
            \Log::info('Test Generate POs button clicked');
            
            $this->dispatch('alert', [
                'type' => 'info',
                'title' => 'Processing',
                'message' => 'Generating purchase orders...'
            ]);

            $lowStockMaterials = RawMaterial::where('current_stock', '<=', 'minimum_stock')->get();
            \Log::info('Low stock materials found: ' . $lowStockMaterials->count());

            if ($lowStockMaterials->isEmpty()) {
                $this->dispatch('alert', [
                    'type' => 'info',
                    'title' => 'Info',
                    'message' => 'No low stock materials found.'
                ]);
                return;
            }

            $generatedPOs = 0;
            $suppliers = Supplier::where('is_active', true)->get();
            \Log::info('Active suppliers found: ' . $suppliers->count());

            if ($suppliers->isEmpty()) {
                $this->dispatch('alert', [
                    'type' => 'error',
                    'title' => 'Error',
                    'message' => 'No active suppliers found. Please add suppliers first.'
                ]);
                return;
            }

            // For each supplier, create a PO with all low stock materials
            foreach ($suppliers as $supplier) {
                \Log::info('Creating PO for supplier: ' . $supplier->name);
                
                $po = PurchaseOrder::create([
                    'po_number' => PurchaseOrder::generatePONumber(),
                    'supplier_id' => $supplier->id,
                    'created_by' => auth()->id(),
                    'priority' => 'high',
                    'order_date' => now(),
                    'expected_delivery_date' => now()->addDays(7),
                    'notes' => 'Auto-generated from low stock materials',
                    'delivery_address' => $supplier->address,
                    'contact_person' => $supplier->contact_person,
                    'phone' => $supplier->phone,
                    'email' => $supplier->email,
                ]);

                foreach ($lowStockMaterials as $material) {
                    // Check if supplier can provide this material
                    $pivot = $supplier->rawMaterials()->where('raw_material_id', $material->id)->first();
                    $unitPrice = $pivot?->pivot?->unit_price ?? 50.00; // Default price if not set
                    $quantity = max(1, $material->minimum_stock - $material->current_stock + 10);

                    $po->items()->create([
                        'raw_material_id' => $material->id,
                        'item_name' => $material->name,
                        'item_code' => $material->code,
                        'description' => $material->category,
                        'quantity_ordered' => $quantity,
                        'unit' => $material->unit,
                        'unit_price' => $unitPrice,
                        'notes' => 'Auto-generated from low stock alert',
                    ]);
                }

                $po->calculateTotals();
                $generatedPOs++;
                \Log::info('PO created: ' . $po->po_number);
            }

            $this->dispatch('alert', [
                'type' => 'success',
                'title' => 'Success',
                'message' => "Generated {$generatedPOs} purchase order(s) from low stock materials!"
            ]);

        } catch (\Exception $e) {
            \Log::error('PO Generation Error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            $this->dispatch('alert', [
                'type' => 'error',
                'title' => 'Error',
                'message' => 'Failed to generate purchase orders: ' . $e->getMessage()
            ]);
        }
    }
}