<?php

namespace App\Livewire\Admin\PurchaseOrders;

use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\RawMaterial;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    #[Title('Purchase Orders')]

    public $showCreateModal = false;
    public $showEditModal = false;
    public $showViewModal = false;
    public $showDeleteModal = false;
    public $selectedPO = null;
    public $search = '';
    public $perPage = 10;
    public $filterStatus = 'all';
    public $filterPriority = 'all';
    public $filterSupplier = 'all';
    public $refreshKey = 0;

    // Form fields
    public $supplier_id;
    public $priority = 'medium';
    public $order_date;
    public $expected_delivery_date;
    public $notes;
    public $terms_conditions;
    public $delivery_address;
    public $contact_person;
    public $phone;
    public $email;
    public $payment_terms = 'net_30';
    public $currency = 'PHP';
    public $tax_amount = 0;
    public $shipping_cost = 0;

    // PO Items
    public $poItems = [];
    public $availableRawMaterials = [];

    protected $rules = [
        'supplier_id' => 'required|exists:suppliers,id',
        'priority' => 'required|in:low,medium,high,urgent',
        'order_date' => 'required|date',
        'expected_delivery_date' => 'nullable|date|after:order_date',
        'notes' => 'nullable|string',
        'terms_conditions' => 'nullable|string',
        'delivery_address' => 'nullable|string',
        'contact_person' => 'nullable|string|max:255',
        'phone' => 'nullable|string|max:20',
        'email' => 'nullable|email|max:255',
        'payment_terms' => 'required|in:net_15,net_30,net_45,net_60,due_on_receipt,custom',
        'currency' => 'required|string|max:3',
        'tax_amount' => 'nullable|numeric|min:0',
        'shipping_cost' => 'nullable|numeric|min:0',
    ];

    public function mount()
    {
        $this->order_date = now()->format('Y-m-d');
        $this->expected_delivery_date = now()->addDays(7)->format('Y-m-d');
        $this->availableRawMaterials = RawMaterial::where('current_stock', '>', 0)->get();
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->availableRawMaterials = RawMaterial::where('current_stock', '>', 0)->get();
        $this->showCreateModal = true;
    }

    public function openEditModal($poId)
    {
        \Log::info('openEditModal called with PO ID: ' . $poId);
        $this->selectedPO = PurchaseOrder::with(['items.rawMaterial', 'supplier'])->findOrFail($poId);
        
        // Set edit modal flag first to prevent updatedSupplierId from interfering
        $this->showEditModal = true;
        
        $this->loadPOData();
        
        // Load available raw materials exactly like Create modal
        $this->availableRawMaterials = RawMaterial::where('current_stock', '>', 0)->get();
        
        $this->dispatch('alert', [
            'type' => 'info',
            'title' => 'Debug',
            'message' => 'Edit modal opened for PO: ' . $poId
        ]);
    }

    public function openViewModal($poId)
    {
        \Log::info('openViewModal called with PO ID: ' . $poId);
        $this->selectedPO = PurchaseOrder::with(['items.rawMaterial', 'supplier', 'createdBy'])->findOrFail($poId);
        $this->showViewModal = true;
        $this->dispatch('alert', [
            'type' => 'info',
            'title' => 'Debug',
            'message' => 'View modal opened for PO: ' . $poId
        ]);
    }

    public function openDeleteModal($poId)
    {
        \Log::info('openDeleteModal called with PO ID: ' . $poId);
        $this->selectedPO = PurchaseOrder::findOrFail($poId);
        $this->showDeleteModal = true;
        $this->dispatch('alert', [
            'type' => 'info',
            'title' => 'Debug',
            'message' => 'Delete modal opened for PO: ' . $poId
        ]);
    }

    public function loadPOData()
    {
        if ($this->selectedPO) {
            $this->supplier_id = $this->selectedPO->supplier_id;
            $this->priority = $this->selectedPO->priority;
            $this->order_date = $this->selectedPO->order_date->format('Y-m-d');
            $this->expected_delivery_date = $this->selectedPO->expected_delivery_date?->format('Y-m-d');
            $this->notes = $this->selectedPO->notes;
            $this->terms_conditions = $this->selectedPO->terms_conditions;
            $this->delivery_address = $this->selectedPO->delivery_address;
            $this->contact_person = $this->selectedPO->contact_person;
            $this->phone = $this->selectedPO->phone;
            $this->email = $this->selectedPO->email;
            $this->payment_terms = $this->selectedPO->payment_terms;
            $this->currency = $this->selectedPO->currency;
            $this->tax_amount = $this->selectedPO->tax_amount;
            $this->shipping_cost = $this->selectedPO->shipping_cost;
            
            $this->poItems = $this->selectedPO->items->map(function ($item) {
                return [
                    'raw_material_id' => $item->raw_material_id,
                    'quantity' => $item->quantity_ordered,
                    'unit_price' => $item->unit_price,
                    'category' => $item->rawMaterial->category ?? '',
                ];
            })->toArray();
        }
    }

    public function updatedSupplierId()
    {
        // Only filter by supplier when creating new PO, not when editing
        if (!$this->showEditModal) {
            if ($this->supplier_id) {
                $supplier = Supplier::find($this->supplier_id);
                if ($supplier) {
                    // For creating new PO, show only low stock materials
                    $this->availableRawMaterials = $supplier->availableRawMaterials()
                        ->where('current_stock', '>', 0)
                        ->where('current_stock', '<=', 'minimum_stock')
                        ->get();
                    
                    // Auto-populate contact details
                    $this->contact_person = $supplier->contact_person;
                    $this->phone = $supplier->phone;
                    $this->email = $supplier->email;
                    $this->delivery_address = $supplier->address;
                }
            } else {
                // If no supplier selected, show all raw materials with stock
                $this->availableRawMaterials = RawMaterial::where('current_stock', '>', 0)->get();
            }
        }
    }

    public function addPOItem()
    {
        $this->poItems[] = [
            'raw_material_id' => '',
            'quantity' => 1,
            'unit_price' => 0,
            'category' => '',
        ];
    }

    public function removePOItem($index)
    {
        unset($this->poItems[$index]);
        $this->poItems = array_values($this->poItems);
    }

    public function updatedPoItems($value, $index)
    {
        if (str_contains($value, 'raw_material_id')) {
            $rawMaterial = RawMaterial::find($this->poItems[$index]['raw_material_id']);
            if ($rawMaterial) {
                $this->poItems[$index]['item_name'] = $rawMaterial->name;
                $this->poItems[$index]['item_code'] = $rawMaterial->code;
                $this->poItems[$index]['description'] = $rawMaterial->category;
                $this->poItems[$index]['category'] = $rawMaterial->category;
                $this->poItems[$index]['unit'] = $rawMaterial->unit;
                
                // Get supplier price if available
                $supplier = Supplier::find($this->supplier_id);
                if ($supplier) {
                    $pivot = $supplier->rawMaterials()->where('raw_material_id', $rawMaterial->id)->first();
                    if ($pivot) {
                        $this->poItems[$index]['unit_price'] = $pivot->pivot->unit_price ?? 0;
                    }
                }
            }
        }
    }

    public function createPurchaseOrder()
    {
        $this->validate();
        
        if (empty($this->poItems)) {
            $this->dispatch('alert', [
                'type' => 'error',
                'title' => 'Error',
                'message' => 'Please add at least one item to the purchase order.'
            ]);
            return;
        }

        $po = PurchaseOrder::create([
            'po_number' => PurchaseOrder::generatePONumber(),
            'supplier_id' => $this->supplier_id,
            'created_by' => auth()->id(),
            'priority' => $this->priority,
            'order_date' => $this->order_date,
            'expected_delivery_date' => $this->expected_delivery_date,
            'notes' => $this->notes,
            'terms_conditions' => $this->terms_conditions,
            'delivery_address' => $this->delivery_address,
            'contact_person' => $this->contact_person,
            'phone' => $this->phone,
            'email' => $this->email,
            'payment_terms' => $this->payment_terms,
            'currency' => $this->currency,
            'tax_amount' => $this->tax_amount,
            'shipping_cost' => $this->shipping_cost,
        ]);

        // Add PO items
        foreach ($this->poItems as $item) {
            if (!empty($item['raw_material_id'])) {
                $rawMaterial = RawMaterial::find($item['raw_material_id']);
                if ($rawMaterial) {
                    $po->items()->create([
                        'raw_material_id' => $item['raw_material_id'],
                        'item_name' => $rawMaterial->name,
                        'item_code' => $rawMaterial->code,
                        'description' => $rawMaterial->description ?? '',
                        'quantity_ordered' => $item['quantity'],
                        'unit' => $rawMaterial->unit,
                        'unit_price' => $item['unit_price'],
                        'total_price' => $item['quantity'] * $item['unit_price'],
                        'notes' => '',
                    ]);
                }
            }
        }

        $po->calculateTotals();

        $this->dispatch('alert', [
            'type' => 'success',
            'title' => 'Success',
            'message' => 'Purchase order created successfully!'
        ]);

        $this->closeModals();
    }

    public function updatePurchaseOrder()
    {
        $this->validate();
        
        if (empty($this->poItems)) {
            $this->dispatch('alert', [
                'type' => 'error',
                'title' => 'Error',
                'message' => 'Please add at least one item to the purchase order.'
            ]);
            return;
        }

        $this->selectedPO->update([
            'supplier_id' => $this->supplier_id,
            'priority' => $this->priority,
            'order_date' => $this->order_date,
            'expected_delivery_date' => $this->expected_delivery_date,
            'notes' => $this->notes,
            'terms_conditions' => $this->terms_conditions,
            'delivery_address' => $this->delivery_address,
            'contact_person' => $this->contact_person,
            'phone' => $this->phone,
            'email' => $this->email,
            'payment_terms' => $this->payment_terms,
            'currency' => $this->currency,
            'tax_amount' => $this->tax_amount,
            'shipping_cost' => $this->shipping_cost,
        ]);

        // Update PO items
        $this->selectedPO->items()->delete();
        foreach ($this->poItems as $item) {
            if (!empty($item['raw_material_id'])) {
                $rawMaterial = RawMaterial::find($item['raw_material_id']);
                if ($rawMaterial) {
                    $this->selectedPO->items()->create([
                        'raw_material_id' => $item['raw_material_id'],
                        'item_name' => $rawMaterial->name,
                        'item_code' => $rawMaterial->code,
                        'description' => $rawMaterial->description ?? '',
                        'quantity_ordered' => $item['quantity'],
                        'unit' => $rawMaterial->unit,
                        'unit_price' => $item['unit_price'],
                        'total_price' => $item['quantity'] * $item['unit_price'],
                        'notes' => '',
                    ]);
                }
            }
        }

        $this->selectedPO->calculateTotals();

        $this->dispatch('alert', [
            'type' => 'success',
            'title' => 'Success',
            'message' => 'Purchase order updated successfully!'
        ]);

        $this->closeModals();
    }

    public function deletePurchaseOrder()
    {
        if ($this->selectedPO) {
            $this->selectedPO->delete();
            
            $this->dispatch('alert', [
                'type' => 'success',
                'title' => 'Success',
                'message' => 'Purchase order deleted successfully!'
            ]);
        }

        $this->closeModals();
        
        // Force complete refresh to fix wire:click bindings
        $this->resetPage();
        $this->refreshKey++;
        
        // Reset all properties to force complete re-render
        $this->reset(['selectedPO', 'showCreateModal', 'showEditModal', 'showViewModal', 'showDeleteModal']);
        
        // Force complete component refresh
        $this->dispatch('$refresh');
        $this->dispatch('refreshActions');
        
        // Force re-render
        $this->render();
        
        // Additional refresh after a short delay
        $this->dispatch('$refresh');
    }

    public function markAsSent()
    {
        if ($this->selectedPO) {
            $this->selectedPO->markAsSent();
            
            $this->dispatch('alert', [
                'type' => 'success',
                'title' => 'Success',
                'message' => 'Purchase order marked as sent!'
            ]);
        }
    }

    public function markAsConfirmed()
    {
        if ($this->selectedPO) {
            $this->selectedPO->markAsConfirmed();
            
            $this->dispatch('alert', [
                'type' => 'success',
                'title' => 'Success',
                'message' => 'Purchase order confirmed!'
            ]);
        }
    }

    public function markAsCompleted()
    {
        if ($this->selectedPO) {
            $this->selectedPO->markAsCompleted();
            
            $this->dispatch('alert', [
                'type' => 'success',
                'title' => 'Success',
                'message' => 'Purchase order completed!'
            ]);
        }
    }

    public function generateFromLowStock()
    {
        try {
            $lowStockMaterials = RawMaterial::where('current_stock', '<=', 'minimum_stock')
                ->with('suppliers')
                ->get();

            if ($lowStockMaterials->isEmpty()) {
                $this->dispatch('alert', [
                    'type' => 'info',
                    'title' => 'Info',
                    'message' => 'No low stock materials found.'
                ]);
                return;
            }

        // Group by supplier
        $supplierGroups = $lowStockMaterials->groupBy(function ($material) {
            return $material->suppliers->first()?->id ?? 'no_supplier';
        });

        foreach ($supplierGroups as $supplierId => $materials) {
            if ($supplierId === 'no_supplier') continue;

            $supplier = Supplier::find($supplierId);
            if (!$supplier) continue;

            $po = PurchaseOrder::create([
                'po_number' => PurchaseOrder::generatePONumber(),
                'supplier_id' => $supplierId,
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

            foreach ($materials as $material) {
                $pivot = $supplier->rawMaterials()->where('raw_material_id', $material->id)->first();
                $unitPrice = $pivot?->pivot?->unit_price ?? 0;
                $quantity = max(1, $material->minimum_stock - $material->current_stock + 10); // Order minimum + buffer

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
        }

        $this->dispatch('alert', [
            'type' => 'success',
            'title' => 'Success',
            'message' => 'Purchase orders generated from low stock materials!'
        ]);
        } catch (\Exception $e) {
            $this->dispatch('alert', [
                'type' => 'error',
                'title' => 'Error',
                'message' => 'Failed to generate purchase orders: ' . $e->getMessage()
            ]);
        }
    }

    public function refreshComponent()
    {
        // This method can be called to refresh the component
        $this->resetPage();
    }


    public function refreshActions()
    {
        $this->refreshKey++;
        $this->dispatch('$refresh');
    }

    public function loadAvailableRawMaterials()
    {
        // Always load all raw materials with stock for editing
        $this->availableRawMaterials = RawMaterial::where('current_stock', '>', 0)->get();
        
        // If supplier is selected, we can optionally filter by supplier
        if ($this->supplier_id) {
            $supplier = Supplier::find($this->supplier_id);
            if ($supplier) {
                // For editing, show all raw materials with stock (not just low stock)
                $this->availableRawMaterials = $supplier->availableRawMaterials()
                    ->where('current_stock', '>', 0)
                    ->get();
            }
        }
    }

    public function closeModals()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->showViewModal = false;
        $this->showDeleteModal = false;
        $this->selectedPO = null;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->supplier_id = '';
        $this->priority = 'medium';
        $this->order_date = now()->format('Y-m-d');
        $this->expected_delivery_date = now()->addDays(7)->format('Y-m-d');
        $this->notes = '';
        $this->terms_conditions = '';
        $this->delivery_address = '';
        $this->contact_person = '';
        $this->phone = '';
        $this->email = '';
        $this->payment_terms = 'net_30';
        $this->currency = 'PHP';
        $this->tax_amount = 0;
        $this->shipping_cost = 0;
        $this->poItems = [];
        $this->availableRawMaterials = [];
    }

    public function render()
    {
        $query = PurchaseOrder::with(['supplier', 'createdBy', 'items']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('po_number', 'like', '%' . $this->search . '%')
                  ->orWhereHas('supplier', function ($sq) {
                      $sq->where('name', 'like', '%' . $this->search . '%')
                         ->orWhere('company', 'like', '%' . $this->search . '%');
                  });
            });
        }

        if ($this->filterStatus !== 'all') {
            $query->where('status', $this->filterStatus);
        }

        if ($this->filterPriority !== 'all') {
            $query->where('priority', $this->filterPriority);
        }

        if ($this->filterSupplier !== 'all') {
            $query->where('supplier_id', $this->filterSupplier);
        }

        $purchaseOrders = $query->latest()->paginate($this->perPage);
        $suppliers = Supplier::active()->get();

        return view('livewire.admin.purchase-orders.index', [
            'purchaseOrders' => $purchaseOrders,
            'suppliers' => $suppliers,
        ]);
    }
}