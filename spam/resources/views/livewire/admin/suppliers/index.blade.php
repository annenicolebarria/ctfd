<div>
    <div class="container-fluid">
        <!-- Session Messages -->
        @if (session()->has('message'))
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                {{ session('message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h2 class="mb-1">
                            <i class="fas fa-truck me-2 text-primary"></i>Supplier Management
                        </h2>
                        <p class="text-muted mb-0">Manage suppliers, track stock notifications, and monitor performance</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <button class="btn btn-warning" wire:click="generatePurchaseOrders" 
                                wire:loading.attr="disabled" wire:target="generatePurchaseOrders"
                                onclick="console.log('Generate POs button clicked');"
                                title="Generate Purchase Orders from Low Stock">
                            <span wire:loading.remove wire:target="generatePurchaseOrders">
                                <i class="fas fa-file-invoice me-1"></i>Generate POs
                            </span>
                            <span wire:loading wire:target="generatePurchaseOrders">
                                <span class="spinner-border spinner-border-sm me-1"></span>Generating...
                            </span>
                        </button>
                        <button class="btn btn-danger" wire:click="testGeneratePOs" 
                                wire:loading.attr="disabled" wire:target="testGeneratePOs"
                                onclick="console.log('Test Generate POs button clicked');"
                                title="Test Generate Purchase Orders">
                            <span wire:loading.remove wire:target="testGeneratePOs">
                                <i class="fas fa-test-tube me-1"></i>Test POs
                            </span>
                            <span wire:loading wire:target="testGeneratePOs">
                                <span class="spinner-border spinner-border-sm me-1"></span>Testing...
                            </span>
                        </button>
                        <button class="btn btn-info" onclick="window.location.href='{{ route('admin.purchase-orders') }}'" title="View Purchase Orders">
                            <i class="fas fa-list me-1"></i>View POs
                        </button>
                        <button class="btn btn-success text-white" wire:click="exportSuppliers" title="Export to CSV">
                            <i class="fas fa-download me-1 text-white"></i>Export CSV
                        </button>
                        <button class="btn btn-primary" wire:click="openCreateModal">
                            <i class="fas fa-plus me-1"></i>Add Supplier
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enhanced Statistics Cards -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                <div class="card bg-primary text-white h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-truck fa-2x"></i>
                            </div>
                            <div>
                                <h4>{{ $analytics['total_suppliers'] }}</h4>
                                <p class="mb-0">Total Suppliers</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                <div class="card bg-success text-white h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                            <div>
                                <h4>{{ $analytics['active_suppliers'] }}</h4>
                                <p class="mb-0">Active Suppliers</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                <div class="card bg-warning text-white h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-exclamation-triangle fa-2x"></i>
                            </div>
                            <div>
                                <h4>{{ $analytics['low_stock_suppliers'] }}</h4>
                                <p class="mb-0">Low Stock Suppliers</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
                <div class="card bg-info text-white h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-bell fa-2x"></i>
                            </div>
                            <div>
                                <h4>{{ $analytics['notification_stats']['total'] }}</h4>
                                <p class="mb-0">Total Notifications</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Analytics Dashboard -->
        <div class="row mb-4">
            <div class="col-lg-6 col-md-12 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Top Suppliers by Products</h5>
                    </div>
                    <div class="card-body">
                        @if($analytics['top_suppliers']->count() > 0)
                            <div class="list-group list-group-flush">
                                @foreach($analytics['top_suppliers'] as $supplier)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $supplier->name }}</strong>
                                        @if($supplier->company)
                                            <br><small class="text-muted">{{ $supplier->company }}</small>
                                        @endif
                                    </div>
                                    <span class="badge bg-primary rounded-pill">{{ $supplier->products_count }} products</span>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted text-center">No suppliers found.</p>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Most Notified Suppliers</h5>
                    </div>
                    <div class="card-body">
                        @if($analytics['most_notified_suppliers']->count() > 0)
                            <div class="list-group list-group-flush">
                                @foreach($analytics['most_notified_suppliers'] as $supplier)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $supplier->name }}</strong>
                                        @if($supplier->company)
                                            <br><small class="text-muted">{{ $supplier->company }}</small>
                                        @endif
                                    </div>
                                    <span class="badge bg-warning rounded-pill">{{ $supplier->stock_notifications_count }} notifications</span>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted text-center">No notifications found.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Notification Statistics -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Notification Statistics</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-lg-3 col-md-6 mb-3">
                                <div class="border rounded p-3">
                                    <h4 class="text-success">{{ $analytics['notification_stats']['delivered'] }}</h4>
                                    <p class="mb-0">Delivered</p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 mb-3">
                                <div class="border rounded p-3">
                                    <h4 class="text-warning">{{ $analytics['notification_stats']['pending'] }}</h4>
                                    <p class="mb-0">Pending</p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 mb-3">
                                <div class="border rounded p-3">
                                    <h4 class="text-danger">{{ $analytics['notification_stats']['failed'] }}</h4>
                                    <p class="mb-0">Failed</p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 mb-3">
                                <div class="border rounded p-3">
                                    <h4 class="text-info">{{ $analytics['notification_stats']['total'] }}</h4>
                                    <p class="mb-0">Total</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mail Configuration Status -->
        <div class="row mb-4">
            <div class="col-12">
                @php
                    $mailDriver = config('mail.default');
                    $mailConfigured = !in_array($mailDriver, ['log', 'array']) && 
                                    (config('mail.mailers.smtp.host') || $mailDriver !== 'smtp');
                @endphp
                
                @if(!$mailConfigured)
                <div class="alert alert-warning d-flex align-items-center" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <div>
                        <strong>Mail Not Configured!</strong> 
                        Email notifications will show as "Pending" until mail is properly configured. 
                        <a href="#" onclick="showMailConfig()" class="alert-link">Click here to configure mail settings.</a>
                    </div>
                </div>
                @else
                <div class="alert alert-success d-flex align-items-center" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <div>
                        <strong>Mail Configured!</strong> 
                        Email notifications are working properly.
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Recent Notifications -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Recent Stock Notifications</h5>
                    </div>
                    <div class="card-body">
                        @php
                            $recentNotifications = \App\Models\StockNotification::with(['supplier', 'product'])
                                ->latest()
                                ->limit(5)
                                ->get();
                        @endphp
                        
                        @if($recentNotifications->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Supplier</th>
                                            <th>Product</th>
                                            <th>Stock Level</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recentNotifications as $notification)
                                        <tr>
                                            <td>{{ $notification->sent_at->format('M j, Y g:i A') }}</td>
                                            <td>{{ $notification->supplier->name }}</td>
                                            <td>{{ $notification->product->product_name }}</td>
                                            <td>
                                                <span class="badge bg-{{ $notification->current_stock <= 0 ? 'danger' : 'warning' }}">
                                                    {{ $notification->current_stock }} / {{ $notification->threshold_stock }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($notification->status === 'delivered')
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-check-circle me-1"></i>Delivered
                                                    </span>
                                                @elseif($notification->status === 'sent')
                                                    <span class="badge bg-info">
                                                        <i class="fas fa-paper-plane me-1"></i>Sent
                                                    </span>
                                                @elseif($notification->status === 'pending')
                                                    <span class="badge bg-warning">
                                                        <i class="fas fa-clock me-1"></i>Pending
                                                    </span>
                                                @else
                                                    <span class="badge bg-danger">
                                                        <i class="fas fa-exclamation-triangle me-1"></i>Failed
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted text-center">No recent notifications found.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters and Search -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-filter me-2"></i>Filters & Search
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-lg-4 col-md-6">
                                <label for="search" class="form-label fw-semibold">Search Suppliers</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-search"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control" 
                                           id="search" 
                                           wire:model.live.debounce.300ms="search" 
                                           placeholder="Search by name, email, company...">
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-6">
                                <label for="filterStatus" class="form-label fw-semibold">Status</label>
                                <select class="form-select" id="filterStatus" wire:model.live="filterStatus">
                                    <option value="all">All Suppliers</option>
                                    <option value="active">Active Only</option>
                                    <option value="inactive">Inactive Only</option>
                                </select>
                            </div>
                            <div class="col-lg-2 col-md-6">
                                <label for="perPage" class="form-label fw-semibold">Per Page</label>
                                <select class="form-select" id="perPage" wire:model.live="perPage">
                                    <option value="10">10 items</option>
                                    <option value="25">25 items</option>
                                    <option value="50">50 items</option>
                                    <option value="100">100 items</option>
                                </select>
                            </div>
                            <div class="col-lg-4 col-md-6 d-flex align-items-end">
                                <div class="d-flex gap-2 w-100">
                                    <button type="button" 
                                            class="btn btn-primary flex-fill text-white" 
                                            wire:click="refreshData"
                                            title="Refresh data">
                                        <i class="fas fa-sync-alt me-1 text-white"></i>Refresh
                                    </button>
                                    <button type="button" 
                                            class="btn btn-info flex-fill text-white" 
                                            wire:click="openBulkModal"
                                            title="Bulk operations">
                                        <i class="fas fa-tasks me-1 text-white"></i>Bulk Actions
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bulk Actions -->
        @if($showBulkActions)
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-info border-0 shadow-sm">
                    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center">
                        <div class="d-flex align-items-center mb-2 mb-md-0 me-md-3">
                            <i class="fas fa-info-circle me-2 fs-5"></i>
                            <div>
                                <strong class="fs-6">{{ count($selectedSuppliers) }} supplier(s) selected</strong>
                                <div class="small text-muted">Choose an action to perform on selected suppliers</div>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-2 ms-md-auto">
                            <div class="btn-group" role="group">
                                <button type="button" 
                                        class="btn btn-success btn-sm" 
                                        wire:click="bulkActivate"
                                        wire:confirm="Activate selected suppliers?"
                                        title="Activate selected suppliers">
                                    <i class="fas fa-check me-1"></i>Activate
                                </button>
                                <button type="button" 
                                        class="btn btn-warning btn-sm" 
                                        wire:click="bulkDeactivate"
                                        wire:confirm="Deactivate selected suppliers?"
                                        title="Deactivate selected suppliers">
                                    <i class="fas fa-pause me-1"></i>Deactivate
                                </button>
                            </div>
                            <div class="btn-group" role="group">
                                <button type="button" 
                                        class="btn btn-info btn-sm" 
                                        wire:click="bulkNotify"
                                        wire:confirm="Send notifications to selected suppliers?"
                                        title="Send notifications to selected suppliers">
                                    <i class="fas fa-bell me-1"></i>Notify
                                </button>
                                <button type="button" 
                                        class="btn btn-danger btn-sm" 
                                        wire:click="bulkDelete"
                                        wire:confirm="Delete selected suppliers? This action cannot be undone."
                                        title="Delete selected suppliers">
                                    <i class="fas fa-trash me-1"></i>Delete
                                </button>
                            </div>
                            <button type="button" 
                                    class="btn btn-outline-secondary btn-sm" 
                                    wire:click="$set('selectedSuppliers', [])"
                                    title="Clear selection">
                                <i class="fas fa-times me-1"></i>Clear
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header bg-white border-bottom">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                    <div class="mb-2 mb-md-0">
                        <h5 class="mb-1">
                            <i class="fas fa-list me-2 text-primary"></i>Suppliers List
                        </h5>
                        <small class="text-muted">Showing {{ $suppliers->firstItem() ?? 0 }} to {{ $suppliers->lastItem() ?? 0 }} of {{ $suppliers->total() }} suppliers</small>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <div class="vr d-none d-md-block"></div>
                        <div class="d-flex gap-1">
                            <button type="button" 
                                    class="btn btn-success btn-sm text-white" 
                                    wire:click="exportSuppliers"
                                    title="Export suppliers to CSV">
                                <i class="fas fa-download me-1 text-white"></i>Export
                            </button>
                            <button type="button" 
                                    class="btn btn-primary btn-sm" 
                                    wire:click="openCreateModal"
                                    title="Add new supplier">
                                <i class="fas fa-plus me-1"></i>Add Supplier
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th class="text-end" style="width: 36px;">
                                </th>
                                <th class="d-none d-md-table-cell">Name</th>
                                <th class="d-none d-lg-table-cell">Email</th>
                                <th class="d-none d-lg-table-cell">Company</th>
                                <th class="d-none d-md-table-cell">Contact Person</th>
                                <th class="d-none d-xl-table-cell">Phone</th>
                                <th class="text-center">Products</th>
                                <th class="text-center d-none d-lg-table-cell">Threshold</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($suppliers as $supplier)
                            <tr class="{{ $supplier->is_active ? '' : 'table-secondary' }}">
                                <td class="text-end">
                                    <div class="d-flex justify-content-end">
                                        <input type="checkbox" 
                                               value="{{ $supplier->id }}" 
                                               wire:model.live="selectedSuppliers" 
                                               class="form-check-input">
                                    </div>
                                </td>
                                <td class="d-none d-md-table-cell">
                                    <div class="d-flex align-items-center">
                                        <div class="me-2">
                                            @if($supplier->is_active)
                                                <i class="fas fa-circle text-success" style="font-size: 8px;"></i>
                                            @else
                                                <i class="fas fa-circle text-secondary" style="font-size: 8px;"></i>
                                            @endif
                                        </div>
                                        <div>
                                            <strong>{{ $supplier->name }}</strong>
                                            @if($supplier->notes)
                                                <br><small class="text-muted">@strlimit($supplier->notes, 30)</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="d-none d-lg-table-cell">
                                    <a href="mailto:{{ $supplier->email }}" class="text-decoration-none">
                                        {{ $supplier->email }}
                                    </a>
                                </td>
                                <td class="d-none d-lg-table-cell">
                                    {{ $supplier->company ?? 'N/A' }}
                                </td>
                                <td class="d-none d-md-table-cell">
                                    {{ $supplier->contact_person ?? 'N/A' }}
                                </td>
                                <td class="d-none d-xl-table-cell">
                                    @if($supplier->phone)
                                        <a href="tel:{{ $supplier->phone }}" class="text-decoration-none">
                                            {{ $supplier->phone }}
                                        </a>
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-info">{{ $supplier->products_count }}</span>
                                    @if($supplier->stock_notifications_count > 0)
                                        <br><small class="text-muted">{{ $supplier->stock_notifications_count }} notifications</small>
                                    @endif
                                </td>
                                <td class="text-center d-none d-lg-table-cell">
                                    <span class="badge bg-warning">{{ $supplier->low_stock_threshold }}</span>
                                </td>
                                <td class="text-center">
                                    @if($supplier->is_active)
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i>Active
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-pause-circle me-1"></i>Inactive
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <!-- Mobile Actions -->
                                    <div class="d-lg-none">
                                        <div class="dropdown">
                                            <button class="btn btn-outline-primary btn-sm dropdown-toggle" 
                                                    type="button" 
                                                    data-bs-toggle="dropdown" 
                                                    aria-expanded="false"
                                                    title="Actions">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <button class="dropdown-item" wire:click="openDetailsModal({{ $supplier->id }})">
                                                        <i class="fas fa-eye me-2 text-white"></i>View Details
                                                    </button>
                                                </li>
                                                <li>
                                                    <button class="dropdown-item" wire:click="openEditModal({{ $supplier->id }})">
                                                        <i class="fas fa-edit me-2 text-white"></i>Edit Supplier
                                                    </button>
                                                </li>
                                                <li>
                                                    <button class="dropdown-item" wire:click="testNotification({{ $supplier->id }})">
                                                        <i class="fas fa-bell me-2 text-warning"></i>Test Notification
                                                    </button>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <button class="dropdown-item text-danger" wire:click="openDeleteModal({{ $supplier->id }})">
                                                        <i class="fas fa-trash me-2"></i>Delete Supplier
                                                    </button>
                                                </li>
                                            </ul>
                                        </div>
</div>

                                    <!-- Desktop Actions -->
                                    <div class="d-none d-lg-block">
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-outline-primary btn-sm" 
                                                    wire:click="openDetailsModal({{ $supplier->id }})" 
                                                    title="View Details">
                                                <i class="fas fa-eye text-white"></i>
                                            </button>
                                            <button class="btn btn-outline-info btn-sm" 
                                                    wire:click="openEditModal({{ $supplier->id }})" 
                                                    title="Edit Supplier">
                                                <i class="fas fa-edit text-white"></i>
                                            </button>
                                            <button class="btn btn-outline-warning btn-sm" 
                                                    wire:click="testNotification({{ $supplier->id }})" 
                                                    title="Test Notification">
                                                <i class="fas fa-bell"></i>
                                            </button>
                                            <button class="btn btn-outline-danger btn-sm" 
                                                    wire:click="openDeleteModal({{ $supplier->id }})" 
                                                    title="Delete Supplier">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center py-4">
                                    <i class="fas fa-truck fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No suppliers found</h5>
                                    <p class="text-muted">
                                        @if($search || $filterStatus !== 'all')
                                            No suppliers match your current filters. Try adjusting your search criteria.
                                        @else
                                            No suppliers have been added yet. Click "Add Supplier" to get started.
                                        @endif
                                    </p>
                                    @if($search || $filterStatus !== 'all')
                                        <button type="button" 
                                                class="btn btn-primary text-white" 
                                                wire:click="clearFilters">
                                            <i class="fas fa-times"></i> Clear Filters
                                        </button>
                                    @endif
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $suppliers->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Create Modal -->
    @if($showCreateModal)
    <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background-color: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-plus-circle me-2"></i>Add New Supplier
                    </h5>
                    <button type="button" class="btn-close btn-close-white" wire:click="closeModals" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="createSupplier">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="name" class="form-label">Supplier Name *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           wire:model="name" id="name" placeholder="Enter supplier name" required>
                                    @error('name') 
                                        <div class="invalid-feedback">{{ $message }}</div> 
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="email" class="form-label">Email *</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           wire:model="email" id="email" placeholder="Enter email address" required>
                                    @error('email') 
                                        <div class="invalid-feedback">{{ $message }}</div> 
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="phone" class="form-label">Phone</label>
                                    <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                           wire:model="phone" id="phone" placeholder="Enter phone number">
                                    @error('phone') 
                                        <div class="invalid-feedback">{{ $message }}</div> 
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="company" class="form-label">Company</label>
                                    <input type="text" class="form-control @error('company') is-invalid @enderror" 
                                           wire:model="company" id="company" placeholder="Enter company name">
                                    @error('company') 
                                        <div class="invalid-feedback">{{ $message }}</div> 
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="contact_person" class="form-label">Contact Person</label>
                            <input type="text" class="form-control @error('contact_person') is-invalid @enderror" 
                                   wire:model="contact_person" id="contact_person" placeholder="Enter contact person name">
                            @error('contact_person') 
                                <div class="invalid-feedback">{{ $message }}</div> 
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="address" class="form-label">Address</label>
                            <textarea class="form-control @error('address') is-invalid @enderror" 
                                      wire:model="address" id="address" rows="3" placeholder="Enter supplier address"></textarea>
                            @error('address') 
                                <div class="invalid-feedback">{{ $message }}</div> 
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="low_stock_threshold" class="form-label">Low Stock Threshold *</label>
                                    <input type="number" class="form-control @error('low_stock_threshold') is-invalid @enderror" 
                                           wire:model="low_stock_threshold" id="low_stock_threshold" min="1" required>
                                    <div class="form-text">Minimum stock level to trigger notifications</div>
                                    @error('low_stock_threshold') 
                                        <div class="invalid-feedback">{{ $message }}</div> 
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <div class="form-check mt-4">
                                        <input class="form-check-input" type="checkbox" wire:model="is_active" id="is_active">
                                        <label class="form-check-label" for="is_active">
                                            <i class="fas fa-check-circle me-1"></i>Active Supplier
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      wire:model="notes" id="notes" rows="3" placeholder="Additional notes about the supplier"></textarea>
                            @error('notes') 
                                <div class="invalid-feedback">{{ $message }}</div> 
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <div class="text-muted small">
                                <i class="fas fa-info-circle me-1"></i>
                                All fields marked with * are required
                            </div>
                            <div class="d-flex gap-2">
                                <button type="button" 
                                        class="btn btn-outline-secondary" 
                                        wire:click="closeModals"
                                        wire:loading.attr="disabled">
                                    <i class="fas fa-times me-1"></i>Cancel
                                </button>
                                <button type="submit" 
                                        class="btn btn-primary" 
                                        wire:loading.attr="disabled">
                                    <span wire:loading.remove wire:target="createSupplier">
                                        <i class="fas fa-save me-1"></i>Create Supplier
                                    </span>
                                    <span wire:loading wire:target="createSupplier">
                                        <i class="fas fa-spinner fa-spin me-1"></i>Creating...
                                    </span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Edit Modal -->
    @if($showEditModal)
    <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background-color: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-edit me-2 text-white"></i>Edit Supplier
                    </h5>
                    <button type="button" class="btn-close btn-close-white" wire:click="closeModals" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="updateSupplier">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="name_edit" class="form-label">Supplier Name *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           wire:model="name" id="name_edit" placeholder="Enter supplier name" required>
                                    @error('name') 
                                        <div class="invalid-feedback">{{ $message }}</div> 
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="email_edit" class="form-label">Email *</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           wire:model="email" id="email_edit" placeholder="Enter email address" required>
                                    @error('email') 
                                        <div class="invalid-feedback">{{ $message }}</div> 
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="phone_edit" class="form-label">Phone</label>
                                    <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                           wire:model="phone" id="phone_edit" placeholder="Enter phone number">
                                    @error('phone') 
                                        <div class="invalid-feedback">{{ $message }}</div> 
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="company_edit" class="form-label">Company</label>
                                    <input type="text" class="form-control @error('company') is-invalid @enderror" 
                                           wire:model="company" id="company_edit" placeholder="Enter company name">
                                    @error('company') 
                                        <div class="invalid-feedback">{{ $message }}</div> 
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="contact_person_edit" class="form-label">Contact Person</label>
                            <input type="text" class="form-control @error('contact_person') is-invalid @enderror" 
                                   wire:model="contact_person" id="contact_person_edit" placeholder="Enter contact person name">
                            @error('contact_person') 
                                <div class="invalid-feedback">{{ $message }}</div> 
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="address_edit" class="form-label">Address</label>
                            <textarea class="form-control @error('address') is-invalid @enderror" 
                                      wire:model="address" id="address_edit" rows="3" placeholder="Enter supplier address"></textarea>
                            @error('address') 
                                <div class="invalid-feedback">{{ $message }}</div> 
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="low_stock_threshold_edit" class="form-label">Low Stock Threshold *</label>
                                    <input type="number" class="form-control @error('low_stock_threshold') is-invalid @enderror" 
                                           wire:model="low_stock_threshold" id="low_stock_threshold_edit" min="1" required>
                                    <div class="form-text">Minimum stock level to trigger notifications</div>
                                    @error('low_stock_threshold') 
                                        <div class="invalid-feedback">{{ $message }}</div> 
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <div class="form-check mt-4">
                                        <input class="form-check-input" type="checkbox" wire:model="is_active" id="is_active_edit">
                                        <label class="form-check-label" for="is_active_edit">
                                            <i class="fas fa-check-circle me-1"></i>Active Supplier
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="notes_edit" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      wire:model="notes" id="notes_edit" rows="3" placeholder="Additional notes about the supplier"></textarea>
                            @error('notes') 
                                <div class="invalid-feedback">{{ $message }}</div> 
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <div class="text-muted small">
                                <i class="fas fa-edit me-1 text-white"></i>
                                Update supplier information
                            </div>
                            <div class="d-flex gap-2">
                                <button type="button" 
                                        class="btn btn-outline-secondary" 
                                        wire:click="closeModals"
                                        wire:loading.attr="disabled">
                                    <i class="fas fa-times me-1"></i>Cancel
                                </button>
                                <button type="submit" 
                                        class="btn btn-info" 
                                        wire:loading.attr="disabled">
                                    <span wire:loading.remove wire:target="updateSupplier">
                                        <i class="fas fa-save me-1"></i>Update Supplier
                                    </span>
                                    <span wire:loading wire:target="updateSupplier">
                                        <i class="fas fa-spinner fa-spin me-1"></i>Updating...
                                    </span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Delete Modal -->
    @if($showDeleteModal)
    <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background-color: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle me-2"></i>Delete Supplier
                    </h5>
                    <button type="button" class="btn-close btn-close-white" wire:click="closeModals" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-warning me-2"></i>
                        <strong>Warning!</strong> This action cannot be undone.
                    </div>
                    <p>Are you sure you want to delete this supplier?</p>
                    @if($selectedSupplier)
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title">{{ $selectedSupplier->name }}</h6>
                            <p class="card-text mb-1"><strong>Email:</strong> {{ $selectedSupplier->email }}</p>
                            <p class="card-text mb-1"><strong>Company:</strong> {{ $selectedSupplier->company ?? 'N/A' }}</p>
                            <p class="card-text mb-0"><strong>Products:</strong> {{ $selectedSupplier->products_count }} products</p>
                        </div>
                    </div>
                    @endif
                </div>
                <div class="modal-footer bg-light">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <div class="text-muted small">
                            <i class="fas fa-exclamation-triangle me-1 text-warning"></i>
                            This action cannot be undone
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" 
                                    class="btn btn-outline-secondary" 
                                    wire:click="closeModals"
                                    wire:loading.attr="disabled">
                                <i class="fas fa-times me-1"></i>Cancel
                            </button>
                            <button type="button" 
                                    class="btn btn-danger" 
                                    wire:click="deleteSupplier" 
                                    wire:loading.attr="disabled">
                                <span wire:loading.remove wire:target="deleteSupplier">
                                    <i class="fas fa-trash me-1"></i>Delete Supplier
                                </span>
                                <span wire:loading wire:target="deleteSupplier">
                                    <i class="fas fa-spinner fa-spin me-1"></i>Deleting...
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Detailed Supplier Modal -->
    @if($showDetailsModal && $selectedSupplier)
    <div class="modal fade show d-block" tabindex="-1" role="dialog" style="background-color: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-truck me-2"></i>Supplier Details - {{ $selectedSupplier->name }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" wire:click="closeModals" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- Basic Information -->
                        <div class="col-lg-6 mb-4">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">Basic Information</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr>
                                            <td><strong>Name:</strong></td>
                                            <td>{{ $selectedSupplier->name }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Email:</strong></td>
                                            <td>
                                                <a href="mailto:{{ $selectedSupplier->email }}" class="text-decoration-none">
                                                    {{ $selectedSupplier->email }}
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Phone:</strong></td>
                                            <td>
                                                @if($selectedSupplier->phone)
                                                    <a href="tel:{{ $selectedSupplier->phone }}" class="text-decoration-none">
                                                        {{ $selectedSupplier->phone }}
                                                    </a>
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Company:</strong></td>
                                            <td>{{ $selectedSupplier->company ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Contact Person:</strong></td>
                                            <td>{{ $selectedSupplier->contact_person ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Status:</strong></td>
                                            <td>
                                                @if($selectedSupplier->is_active)
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-check-circle me-1"></i>Active
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">
                                                        <i class="fas fa-pause-circle me-1"></i>Inactive
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Low Stock Threshold:</strong></td>
                                            <td>
                                                <span class="badge bg-warning">{{ $selectedSupplier->low_stock_threshold }}</span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Statistics -->
                        <div class="col-lg-6 mb-4">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">Statistics</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-6 mb-3">
                                            <div class="border rounded p-3">
                                                <h4 class="text-primary">{{ $selectedSupplier->products_count }}</h4>
                                                <p class="mb-0">Products</p>
                                            </div>
                                        </div>
                                        <div class="col-6 mb-3">
                                            <div class="border rounded p-3">
                                                <h4 class="text-warning">{{ $selectedSupplier->stock_notifications_count }}</h4>
                                                <p class="mb-0">Notifications</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Address -->
                        @if($selectedSupplier->address)
                        <div class="col-12 mb-4">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">Address</h6>
                                </div>
                                <div class="card-body">
                                    <p class="mb-0">{{ $selectedSupplier->address }}</p>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Notes -->
                        @if($selectedSupplier->notes)
                        <div class="col-12 mb-4">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">Notes</h6>
                                </div>
                                <div class="card-body">
                                    <p class="mb-0">{{ $selectedSupplier->notes }}</p>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Products -->
                        <div class="col-12 mb-4">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">Products ({{ $selectedSupplier->products->count() }})</h6>
                                </div>
                                <div class="card-body">
                                    @if($selectedSupplier->products->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>Product Name</th>
                                                        <th>Code</th>
                                                        <th>Stock</th>
                                                        <th>Price</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($selectedSupplier->products as $product)
                                                    <tr>
                                                        <td>{{ $product->product_name }}</td>
                                                        <td>{{ $product->product_code }}</td>
                                                        <td>
                                                            <span class="badge bg-{{ $product->product_stock <= 0 ? 'danger' : ($product->product_stock <= $selectedSupplier->low_stock_threshold ? 'warning' : 'success') }}">
                                                                {{ $product->product_stock }}
                                                            </span>
                                                        </td>
                                                        <td>₱{{ number_format($product->product_price, 2) }}</td>
                                                        <td>
                                                            <span class="badge bg-{{ $product->product_status === 'active' ? 'success' : 'secondary' }}">
                                                                {{ ucfirst($product->product_status) }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <p class="text-muted text-center">No products assigned to this supplier.</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Recent Notifications -->
                        @if($selectedSupplier->stockNotifications->count() > 0)
                        <div class="col-12 mb-4">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">Recent Notifications ({{ $selectedSupplier->stockNotifications->count() }})</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Product</th>
                                                    <th>Stock Level</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($selectedSupplier->stockNotifications->take(10) as $notification)
                                                <tr>
                                                    <td>{{ $notification->sent_at->format('M j, Y g:i A') }}</td>
                                                    <td>{{ $notification->product->product_name }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ $notification->current_stock <= 0 ? 'danger' : 'warning' }}">
                                                            {{ $notification->current_stock }} / {{ $notification->threshold_stock }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if($notification->status === 'delivered')
                                                            <span class="badge bg-success">
                                                                <i class="fas fa-check-circle me-1"></i>Delivered
                                                            </span>
                                                        @elseif($notification->status === 'sent')
                                                            <span class="badge bg-info">
                                                                <i class="fas fa-paper-plane me-1"></i>Sent
                                                            </span>
                                                        @elseif($notification->status === 'pending')
                                                            <span class="badge bg-warning">
                                                                <i class="fas fa-clock me-1"></i>Pending
                                                            </span>
                                                        @else
                                                            <span class="badge bg-danger">
                                                                <i class="fas fa-exclamation-triangle me-1"></i>Failed
                                                            </span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <div class="text-muted small">
                            <i class="fas fa-info-circle me-1"></i>
                            Supplier ID: {{ $selectedSupplier->id }} | Created: {{ $selectedSupplier->created_at->format('M j, Y') }}
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" 
                                    class="btn btn-outline-info" 
                                    wire:click="openEditModal({{ $selectedSupplier->id }})"
                                    title="Edit this supplier">
                                <i class="fas fa-edit me-1 text-white"></i>Edit Supplier
                            </button>
                            <button type="button" 
                                    class="btn btn-outline-warning" 
                                    wire:click="testNotification({{ $selectedSupplier->id }})"
                                    title="Send test notification">
                                <i class="fas fa-bell me-1"></i>Test Notification
                            </button>
                            <button type="button" 
                                    class="btn btn-outline-secondary" 
                                    wire:click="closeModals">
                                <i class="fas fa-times me-1"></i>Close
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <script>
        document.addEventListener('livewire:navigated', function() {
            console.log('Livewire navigated event fired');
            
            Livewire.on('alert', (e) => {
                console.log('Alert event received:', e);
                const { title, message, type } = e;
                Swal.fire({
                    title: title,
                    icon: type,
                    text: message,
                    showCloseButton: true,
                    showCancelButton: true,
                    cancelButtonText: 'Okay',
                    showConfirmButton: false
                });
            });
        });

        // Also listen for the initial load
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded, setting up Livewire listeners');
            
            Livewire.on('alert', (e) => {
                console.log('Alert event received (DOM loaded):', e);
                const { title, message, type } = e;
                Swal.fire({
                    title: title,
                    icon: type,
                    text: message,
                    showCloseButton: true,
                    showCancelButton: true,
                    cancelButtonText: 'Okay',
                    showConfirmButton: false
                });
            });
        });

        function showMailConfig() {
            Swal.fire({
                title: 'Mail Configuration',
                html: `
                    <div class="text-start">
                        <p>To enable email notifications, add these settings to your <code>.env</code> file:</p>
                        <pre class="bg-light p-3 rounded">
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="Natura System"
                        </pre>
                        <p><strong>For Gmail:</strong></p>
                        <ul>
                            <li>Enable 2-factor authentication</li>
                            <li>Generate an App Password</li>
                            <li>Use the App Password as MAIL_PASSWORD</li>
                        </ul>
                        <p><strong>After updating .env:</strong></p>
                        <ul>
                            <li>Run: <code>php artisan config:clear</code></li>
                            <li>Test notifications will work properly</li>
                        </ul>
                    </div>
                `,
                width: '600px',
                showCloseButton: true,
                showConfirmButton: false
            });
        }
    </script>

    @push('styles')
    <style>
        /* Enhanced Button Styling */
        .btn-group .btn {
            border-radius: 0.375rem;
        }
        
        .btn-group .btn:first-child {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }
        
        .btn-group .btn:last-child {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }
        
        .btn-group .btn:not(:first-child):not(:last-child) {
            border-radius: 0;
        }
        
        /* Enhanced Card Styling */
        .card {
            /* Removed animations for simpler interface */
        }
        
        /* Enhanced Table Styling */
        /* Removed hover effects for simpler interface */
        
        /* Enhanced Modal Styling */
        .modal-content {
            border: none;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
        
        .modal-header {
            border-bottom: 1px solid rgba(0, 0, 0, 0.125);
        }
        
        .modal-footer {
            border-top: 1px solid rgba(0, 0, 0, 0.125);
        }
        
        /* Enhanced Alert Styling */
        .alert {
            border: none;
            border-radius: 0.5rem;
        }
        
        /* Enhanced Form Styling */
        .form-control:focus,
        .form-select:focus {
            border-color: #80bdff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        
        /* Enhanced Badge Styling */
        .badge {
            font-size: 0.75em;
            font-weight: 500;
        }
        
        /* Enhanced Button Loading States */
        .btn:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }
        
        /* Responsive Improvements */
        @media (max-width: 768px) {
            .btn-group-vertical .btn {
                margin-bottom: 1.25rem;
            }
            
            .d-flex.gap-2 {
                gap: 0.5rem !important;
            }
        }
        
        /* Enhanced Dropdown Styling */
        .dropdown-menu {
            border: none;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            border-radius: 0.5rem;
        }
        
        .dropdown-item {
            padding: 0.5rem 1rem;
            /* Removed hover transitions for simpler interface */
        }
        
        /* Enhanced Statistics Cards */
        .card.bg-primary,
        .card.bg-success,
        .card.bg-warning,
        .card.bg-info {
            background: linear-gradient(135deg, var(--bs-primary) 0%, var(--bs-primary-dark) 100%);
        }
        
        .card.bg-success {
            background: linear-gradient(135deg, var(--bs-success) 0%, var(--bs-success-dark) 100%);
        }
        
        .card.bg-warning {
            background: linear-gradient(135deg, var(--bs-warning) 0%, var(--bs-warning-dark) 100%);
        }
        
        .card.bg-info {
            background: linear-gradient(135deg, var(--bs-info) 0%, var(--bs-info-dark) 100%);
        }
        
        /* Checkbox Alignment and Styling */
        .form-check-input {
            margin: 0;
            /* Removed scale animation for simpler interface */
        }
        
        .table th.text-center,
        .table td.text-center,
        .table th.text-start,
        .table td.text-start,
        .table th.text-end,
        .table td.text-end {
            vertical-align: middle;
        }
        
        .table th.text-center,
        .table th.text-start,
        .table th.text-end {
            padding: 0.75rem 0.5rem;
        }
        
        .table td.text-center,
        .table td.text-start,
        .table td.text-end {
            padding: 0.75rem 0.5rem;
        }
        
        /* Ensure checkbox column has consistent width */
        .table th:first-child,
        .table td:first-child {
            width: 36px;
            min-width: 36px;
            max-width: 36px;
        }
    </style>
    @endpush
</div>