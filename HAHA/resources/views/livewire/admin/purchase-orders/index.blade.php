<div>
    <div class="container-fluid">
        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="mb-1">Purchase Orders</h2>
                        <p class="text-muted mb-0">Manage purchase orders and low stock alerts</p>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-warning" wire:click="generateFromLowStock">
                            <i class="fas fa-exclamation-triangle"></i> Generate from Low Stock
                        </button>
                        <button class="btn btn-primary" wire:click="openCreateModal">
                            <i class="fas fa-plus"></i> Create Purchase Order
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Purchase Orders Table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>PO Number</th>
                                        <th>Supplier</th>
                                        <th>Materials</th>
                                        <th>Status</th>
                                        <th>Priority</th>
                                        <th>Order Date</th>
                                        <th>Total Amount</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody data-refresh-key="{{ $refreshKey }}">
                                    @forelse($purchaseOrders as $po)
                                        <tr>
                                            <td><strong>{{ $po->po_number }}</strong></td>
                                            <td>{{ $po->supplier->name }}</td>
                                            <td>
                                                @if($po->items->count() > 0)
                                                    <div class="d-flex flex-wrap gap-1">
                                                        @foreach($po->items->take(2) as $item)
                                                            <span class="badge bg-primary text-white">
                                                                @strlimit($item->item_name, 15)
                                                                <br><small class="text-light">({{ $item->rawMaterial->category ?? 'N/A' }})</small>
                                                            </span>
                                                        @endforeach
                                                        @if($po->items->count() > 2)
                                                            <span class="badge bg-secondary">
                                                                +{{ $po->items->count() - 2 }} more
                                                            </span>
                                                        @endif
                                                    </div>
                                                @else
                                                    <span class="text-muted">No items</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $po->status_badge }}">
                                                    {{ ucfirst(str_replace('_', ' ', $po->status)) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $po->priority_badge }}">
                                                    {{ ucfirst($po->priority) }}
                                                </span>
                                            </td>
                                            <td>{{ $po->order_date->format('M d, Y') }}</td>
                                            <td><strong>{{ number_format($po->total_amount, 2) }} {{ $po->currency }}</strong></td>
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-info dropdown-toggle" type="button" 
                                                            data-bs-toggle="dropdown" aria-expanded="false"
                                                            data-dropdown-id="po-{{ $po->id }}">
                                                        Actions
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <a class="dropdown-item" href="#" wire:click="openViewModal({{ $po->id }})" wire:key="view-{{ $po->id }}">
                                                                <i class="fas fa-eye"></i> View Details
                                                            </a>
                                                        </li>
                                                        @if($po->status === 'draft')
                                                            <li>
                                                                <a class="dropdown-item" href="#" wire:click="openEditModal({{ $po->id }})" wire:key="edit-{{ $po->id }}">
                                                                    <i class="fas fa-edit"></i> Edit
                                                                </a>
                                                            </li>
                                                        @endif
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <a class="dropdown-item text-danger" href="#" wire:click="openDeleteModal({{ $po->id }})" wire:key="delete-{{ $po->id }}">
                                                                <i class="fas fa-trash"></i> Delete
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4">
                                                <div class="text-muted">
                                                    <i class="fas fa-file-invoice fa-3x mb-3"></i>
                                                    <p>No purchase orders found</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Create/Edit Modal -->
    @if($showCreateModal || $showEditModal)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ $showCreateModal ? 'Create' : 'Edit' }} Purchase Order</h5>
                        <button type="button" class="btn-close" wire:click="closeModals"></button>
                    </div>
                    <div class="modal-body">
                        <form wire:submit.prevent="{{ $showCreateModal ? 'createPurchaseOrder' : 'updatePurchaseOrder' }}">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Supplier *</label>
                                    <select class="form-select" wire:model="supplier_id">
                                        <option value="">Select Supplier</option>
                                        @foreach($suppliers as $supplier)
                                            <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('supplier_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Priority *</label>
                                    <select class="form-select" wire:model="priority">
                                        <option value="low">Low</option>
                                        <option value="medium">Medium</option>
                                        <option value="high">High</option>
                                        <option value="urgent">Urgent</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Order Date *</label>
                                    <input type="date" class="form-control" wire:model="order_date">
                                    @error('order_date') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Expected Delivery Date</label>
                                    <input type="date" class="form-control" wire:model="expected_delivery_date">
                                </div>
                            </div>
                            
                            <!-- PO Items Section -->
                            <div class="mb-3">
                                <label class="form-label">Purchase Order Items</label>
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover">
                                        <thead class="table-dark">
                                            <tr>
                                                <th style="min-width: 200px;">Raw Material</th>
                                                <th style="min-width: 120px;">Category</th>
                                                <th style="min-width: 100px;">Quantity</th>
                                                <th style="min-width: 120px;">Unit Price</th>
                                                <th style="min-width: 120px;">Total</th>
                                                <th style="min-width: 80px;">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($poItems as $index => $item)
                                                <tr class="align-middle">
                                                    <td>
                                                        <select class="form-select form-select-sm" wire:model="poItems.{{ $index }}.raw_material_id">
                                                            <option value="">Select Material</option>
                                                            @if($availableRawMaterials && count($availableRawMaterials) > 0)
                                                                @foreach($availableRawMaterials as $material)
                                                                    <option value="{{ $material->id }}">
                                                                        {{ $material->name }} - {{ $material->category }} (Stock: {{ $material->current_stock }} {{ $material->unit }})
                                                                    </option>
                                                                @endforeach
                                                            @else
                                                                <option value="" disabled>No materials available</option>
                                                            @endif
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-secondary">
                                                            {{ $item['category'] ?? 'N/A' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <input type="number" class="form-control form-control-sm" 
                                                               wire:model="poItems.{{ $index }}.quantity" 
                                                               min="1" step="0.01">
                                                    </td>
                                                    <td>
                                                        <input type="number" class="form-control form-control-sm" 
                                                               wire:model="poItems.{{ $index }}.unit_price" 
                                                               min="0" step="0.01">
                                                    </td>
                                                    <td>
                                                        <span class="fw-bold text-primary">
                                                            ₱{{ number_format(($item['quantity'] ?? 0) * ($item['unit_price'] ?? 0), 2) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <button type="button" class="btn btn-sm btn-danger" 
                                                                wire:click="removePOItem({{ $index }})">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            @if(count($poItems) == 0)
                                                <tr>
                                                    <td colspan="6" class="text-center text-muted py-4">
                                                        <i class="fas fa-box-open fa-2x mb-2"></i>
                                                        <br>
                                                        No items added yet. Click "Add Item" to start.
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                                <button type="button" class="btn btn-sm btn-primary" wire:click="addPOItem">
                                    <i class="fas fa-plus"></i> Add Item
                                </button>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Notes</label>
                                    <textarea class="form-control" wire:model="notes" rows="3"></textarea>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Terms & Conditions</label>
                                    <textarea class="form-control" wire:model="terms_conditions" rows="3"></textarea>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="closeModals">Cancel</button>
                        <button type="button" class="btn btn-primary" 
                                wire:click="{{ $showCreateModal ? 'createPurchaseOrder' : 'updatePurchaseOrder' }}">
                            {{ $showCreateModal ? 'Create' : 'Update' }} Purchase Order
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- View Modal -->
    @if($showViewModal)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Purchase Order Details</h5>
                        <button type="button" class="btn-close" wire:click="closeModals"></button>
                    </div>
                    <div class="modal-body">
                        @if($selectedPO)
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>PO Information</h6>
                                    <p><strong>PO Number:</strong> {{ $selectedPO->po_number }}</p>
                                    <p><strong>Supplier:</strong> {{ $selectedPO->supplier->name }}</p>
                                    <p><strong>Status:</strong> 
                                        <span class="badge bg-{{ $selectedPO->status_badge }}">
                                            {{ ucfirst(str_replace('_', ' ', $selectedPO->status)) }}
                                        </span>
                                    </p>
                                    <p><strong>Priority:</strong> 
                                        <span class="badge bg-{{ $selectedPO->priority_badge }}">
                                            {{ ucfirst($selectedPO->priority) }}
                                        </span>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <h6>Dates</h6>
                                    <p><strong>Order Date:</strong> {{ $selectedPO->order_date->format('M d, Y') }}</p>
                                    <p><strong>Expected Delivery:</strong> {{ $selectedPO->expected_delivery_date?->format('M d, Y') ?? 'N/A' }}</p>
                                    <p><strong>Created By:</strong> {{ $selectedPO->createdBy->name }}</p>
                                </div>
                            </div>
                            
                            @if($selectedPO->items->count() > 0)
                                <h6 class="mt-3">Items</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Material</th>
                                                <th>Quantity</th>
                                                <th>Unit Price</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($selectedPO->items as $item)
                                                <tr>
                                                    <td>{{ $item->rawMaterial->name }}</td>
                                                    <td>{{ $item->quantity }}</td>
                                                    <td>{{ number_format($item->unit_price, 2) }}</td>
                                                    <td>{{ number_format($item->total_price, 2) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                            
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <p><strong>Subtotal:</strong> {{ number_format($selectedPO->subtotal, 2) }} {{ $selectedPO->currency }}</p>
                                    <p><strong>Tax Amount:</strong> {{ number_format($selectedPO->tax_amount, 2) }} {{ $selectedPO->currency }}</p>
                                    <p><strong>Shipping Cost:</strong> {{ number_format($selectedPO->shipping_cost, 2) }} {{ $selectedPO->currency }}</p>
                                </div>
                                <div class="col-md-6">
                                    <h5><strong>Total Amount: {{ number_format($selectedPO->total_amount, 2) }} {{ $selectedPO->currency }}</strong></h5>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="closeModals">Close</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Delete Modal -->
    @if($showDeleteModal)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Delete Purchase Order</h5>
                        <button type="button" class="btn-close" wire:click="closeModals"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to delete this purchase order?</p>
                        @if($selectedPO)
                            <p><strong>PO Number:</strong> {{ $selectedPO->po_number }}</p>
                            <p><strong>Supplier:</strong> {{ $selectedPO->supplier->name }}</p>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="closeModals">Cancel</button>
                        <button type="button" class="btn btn-danger" wire:click="deletePurchaseOrder">Delete</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
let livewireComponent = null;
let eventListenersAttached = false;

document.addEventListener('DOMContentLoaded', function() {
    initializeComponents();
    setupActionHandlers();
});

document.addEventListener('livewire:load', function () {
    initializeComponents();
    setupActionHandlers();
});

document.addEventListener('livewire:updated', function () {
    setTimeout(function() {
        initializeComponents();
        setupActionHandlers();
    }, 150);
});

// Listen for custom refresh events
document.addEventListener('refreshActions', function () {
    setTimeout(function() {
        initializeComponents();
        setupActionHandlers();
        
        // Force dropdown re-initialization
        setTimeout(function() {
            var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
            dropdownElementList.forEach(function(element) {
                var dropdown = bootstrap.Dropdown.getInstance(element);
                if (!dropdown) {
                    new bootstrap.Dropdown(element);
                }
            });
        }, 300);
        
        // Additional refresh after longer delay
        setTimeout(function() {
            initializeComponents();
        }, 500);
    }, 200);
});

// Listen for Livewire refresh
document.addEventListener('livewire:refresh', function () {
    setTimeout(function() {
        initializeComponents();
        setupActionHandlers();
    }, 150);
});

// Listen for component refresh
document.addEventListener('livewire:navigated', function () {
    setTimeout(function() {
        initializeComponents();
        setupActionHandlers();
    }, 100);
});

function getLivewireComponent() {
    try {
        // Method 1: Try to find by wire:id attribute
        const wireElement = document.querySelector('[wire\\:id]');
        if (wireElement) {
            const wireId = wireElement.getAttribute('wire:id');
            livewireComponent = Livewire.find(wireId);
            if (livewireComponent) {
                return livewireComponent;
            }
        }
        
        // Method 2: Try to get any Livewire component
        const allComponents = Livewire.all();
        if (allComponents.length > 0) {
            livewireComponent = allComponents[0];
            return livewireComponent;
        }
        
        // Method 3: Try to find by data-wire-id
        const dataWireElement = document.querySelector('[data-wire-id]');
        if (dataWireElement) {
            const wireId = dataWireElement.getAttribute('data-wire-id');
            livewireComponent = Livewire.find(wireId);
            if (livewireComponent) {
                return livewireComponent;
            }
        }
        
        // Method 4: Try to find by wire:key
        const wireKeyElement = document.querySelector('[wire\\:key]');
        if (wireKeyElement) {
            const wireKey = wireKeyElement.getAttribute('wire:key');
            for (let component of Livewire.all()) {
                if (component.id === wireKey) {
                    livewireComponent = component;
                    return livewireComponent;
                }
            }
        }
        
        return null;
    } catch (error) {
        return null;
    }
}

function setupActionHandlers() {
    // Remove existing event listeners to prevent duplicates
    document.removeEventListener('click', handleActionClick);
    
    // Add event delegation for action buttons
    document.addEventListener('click', handleActionClick);
    
    eventListenersAttached = true;
}

// Direct action handlers using Livewire global dispatch
function handleViewAction(poId) {
    event.preventDefault();
    event.stopPropagation();
    
    try {
        Livewire.dispatch('openViewModal', { poId: poId });
    } catch (error) {
        // Silent error handling
    }
}

function handleEditAction(poId) {
    event.preventDefault();
    event.stopPropagation();
    
    try {
        Livewire.dispatch('openEditModal', { poId: poId });
    } catch (error) {
        // Silent error handling
    }
}

function handleDeleteAction(poId) {
    event.preventDefault();
    event.stopPropagation();
    
    try {
        Livewire.dispatch('openDeleteModal', { poId: poId });
    } catch (error) {
        // Silent error handling
    }
}

function handleActionClick(event) {
    const target = event.target.closest('.action-btn');
    if (!target) {
        return;
    }
    
    event.preventDefault();
    event.stopPropagation();
    
    const action = target.getAttribute('data-action');
    const poId = target.getAttribute('data-po-id');
    
    // Get or refresh Livewire component
    if (!livewireComponent) {
        livewireComponent = getLivewireComponent();
    }
    
    if (!livewireComponent) {
        return;
    }
    
    try {
        switch(action) {
            case 'view':
                livewireComponent.call('openViewModal', poId);
                break;
            case 'edit':
                livewireComponent.call('openEditModal', poId);
                break;
            case 'delete':
                livewireComponent.call('openDeleteModal', poId);
                break;
        }
    } catch (error) {
        // Try to refresh component and retry
        livewireComponent = getLivewireComponent();
        if (livewireComponent) {
            try {
                switch(action) {
                    case 'view':
                        livewireComponent.call('openViewModal', poId);
                        break;
                    case 'edit':
                        livewireComponent.call('openEditModal', poId);
                        break;
                    case 'delete':
                        livewireComponent.call('openDeleteModal', poId);
                        break;
                }
            } catch (retryError) {
                // Silent error handling
            }
        }
    }
}

function initializeComponents() {
    // Dispose existing tooltips to prevent conflicts
    var existingTooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    existingTooltips.forEach(function(element) {
        var tooltip = bootstrap.Tooltip.getInstance(element);
        if (tooltip) {
            tooltip.dispose();
        }
    });
    
    // Dispose existing dropdowns
    var existingDropdowns = document.querySelectorAll('.dropdown-toggle');
    existingDropdowns.forEach(function(element) {
        var dropdown = bootstrap.Dropdown.getInstance(element);
        if (dropdown) {
            dropdown.dispose();
        }
    });
    
    // Initialize dropdowns
    var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
    var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
        try {
            return new bootstrap.Dropdown(dropdownToggleEl);
        } catch (error) {
            return null;
        }
    });
    
    // Initialize tooltips (only if any exist)
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}
</script>
