@php
    use Illuminate\Support\Facades\Storage;
@endphp

<div>
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Out of Stock Tracker</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Out of Stock Tracker</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12 mb-3">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3 class="h4 fw-bold">{{ $stats['total'] }}</h3>
                            <p class="mb-0 fw-medium">Total Products</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12 mb-3">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3 class="h4 fw-bold">{{ $stats['out_of_stock'] }}</h3>
                            <p class="mb-0 fw-medium">Out of Stock</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-ban"></i>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12 mb-3">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3 class="h4 fw-bold">{{ $stats['low_stock'] }}</h3>
                            <p class="mb-0 fw-medium">Low Stock</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-battery-quarter"></i>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12 mb-3">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3 class="h4 fw-bold">{{ $stats['in_stock'] }}</h3>
                            <p class="mb-0 fw-medium">In Stock</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-battery-full"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters and Search -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-header bg-light">
                            <h3 class="card-title mb-0">
                                <i class="fas fa-filter me-2"></i>Filters & Search
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-lg-4 col-md-6 col-12">
                                    <label for="search" class="form-label fw-medium">Search Products</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-search"></i>
                                        </span>
                                        <input type="text" class="form-control" id="search"
                                            wire:model.live.debounce.300ms="search"
                                            placeholder="Search by product name, code, or supplier...">
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-12">
                                    <label for="filterStatus" class="form-label fw-medium">Stock Status</label>
                                    <select class="form-select" id="filterStatus" wire:model.live="filterStatus">
                                        <option value="all">All Products</option>
                                        <option value="out_of_stock">Out of Stock</option>
                                        <option value="low_stock">Low Stock</option>
                                        <option value="in_stock">In Stock</option>
                                    </select>
                                </div>
                                <div class="col-lg-5 col-12 d-flex align-items-end">
                                    <div class="d-flex flex-wrap gap-2 w-100">
                                        <button type="button" class="btn btn-outline-secondary"
                                            wire:click="clearFilters">
                                            <i class="fas fa-times me-1"></i>
                                            <span class="d-none d-sm-inline">Clear Filters</span>
                                        </button>
                                        <button type="button" class="btn btn-primary" wire:click="$refresh">
                                            <i class="fas fa-sync me-1"></i>
                                            <span class="d-none d-sm-inline">Refresh</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Products Table -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-header bg-light">
                            <div class="d-flex justify-content-between align-items-center">
                                <h3 class="card-title mb-0">
                                    <i class="fas fa-boxes me-2"></i>Products with Suppliers
                                </h3>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="selectAll"
                                        wire:model.live="selectAll">
                                    <label class="form-check-label fw-medium" for="selectAll">
                                        Select All
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            @if($products->count() > 0)
                                <!-- Desktop Table View -->
                                <div class="table-responsive d-none d-lg-block">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-dark">
                                            <tr>
                                                <th width="50" class="text-center">
                                                </th>
                                                <th>
                                                    <i class="fas fa-box me-1"></i>Product
                                                </th>
                                                <th>
                                                    <i class="fas fa-truck me-1"></i>Supplier
                                                </th>
                                                <th class="text-center">
                                                    <i class="fas fa-warehouse me-1"></i>Current Stock
                                                </th>
                                                <th class="text-center">
                                                    <i class="fas fa-exclamation-triangle me-1"></i>Threshold
                                                </th>
                                                <th class="text-center">
                                                    <i class="fas fa-info-circle me-1"></i>Status
                                                </th>
                                                <th class="text-center">
                                                    <i class="fas fa-clock me-1"></i>Last Updated
                                                </th>
                                                <th width="200" class="text-center">
                                                    <i class="fas fa-cogs me-1"></i>Actions
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($products as $product)
                                                <tr
                                                    class="{{ $this->getStockStatus($product) === 'out_of_stock' ? 'table-danger' : ($this->getStockStatus($product) === 'low_stock' ? 'table-warning' : '') }}">
                                                    <td class="text-center">
                                                        <input type="checkbox" value="{{ $product->id }}"
                                                            wire:model.live="selectedProducts" class="form-check-input">
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            @if($product->product_image)
                                                                <img src="{{ Storage::url($product->product_image) }}"
                                                                    alt="{{ $product->product_name }}" class="img-thumbnail me-2"
                                                                    style="width: 40px; height: 40px; object-fit: cover;">
                                                            @else
                                                                <div class="bg-light d-flex align-items-center justify-content-center me-2"
                                                                    style="width: 40px; height: 40px; border-radius: 4px;">
                                                                    <i class="fas fa-image text-muted"></i>
                                                                </div>
                                                            @endif
                                                            <div>
                                                                <strong>{{ $product->product_name }}</strong>
                                                                <br>
                                                                <small class="text-muted">{{ $product->product_code }}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <strong>{{ $product->supplier->name }}</strong>
                                                            @if($product->supplier->company)
                                                                <br><small
                                                                    class="text-muted">{{ $product->supplier->company }}</small>
                                                            @endif
                                                            <br><small
                                                                class="text-muted">{{ $product->supplier->email }}</small>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        <span
                                                            class="badge bg-{{ $product->product_stock <= 0 ? 'danger' : ($product->product_stock <= ($product->supplier->low_stock_threshold ?? 10) ? 'warning' : 'success') }} px-3 py-2"
                                                            style="color: white !important;">
                                                            {{ $product->product_stock }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge bg-info px-3 py-2" style="color: white !important;">
                                                            {{ $product->supplier->low_stock_threshold ?? 10 }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <span
                                                            class="badge bg-{{ $this->getStockStatusBadge($product) }} px-3 py-2"
                                                            style="color: white !important;">
                                                            <i
                                                                class="fas fa-{{ $this->getStockStatus($product) === 'out_of_stock' ? 'exclamation-triangle' : ($this->getStockStatus($product) === 'low_stock' ? 'exclamation-circle' : 'check-circle') }} me-1"></i>
                                                            {{ $this->getStockStatusText($product) }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <small class="text-muted"
                                                            style="color: black !important;">{{ $product->updated_at->format('M j, Y g:i A') }}</small>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="btn-group" role="group">
                                                            <button type="button" class="btn btn-warning"
                                                                wire:click="notifySupplier({{ $product->id }})"
                                                                title="Notify Supplier"
                                                                style="min-width: 80px; white-space: nowrap;">
                                                                <i class="fas fa-paper-plane me-1" style="color: white;"></i>
                                                                <span style="color: white;">Notify</span>
                                                            </button>
                                                            <a href="{{ route('admin.products') }}?edit={{ $product->id }}"
                                                                class="btn btn-info" title="Edit Product"
                                                                style="min-width: 80px; white-space: nowrap;">
                                                                <i class="fas fa-edit me-1"></i>
                                                                <span>Edit</span>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Mobile Card View -->
                                <div class="d-lg-none">
                                    @foreach($products as $product)
                                        <div
                                            class="card mb-3 {{ $this->getStockStatus($product) === 'out_of_stock' ? 'border-danger' : ($this->getStockStatus($product) === 'low_stock' ? 'border-warning' : '') }}">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <div class="form-check">
                                                        <input type="checkbox" value="{{ $product->id }}"
                                                            wire:model.live="selectedProducts" class="form-check-input">
                                                    </div>
                                                    <span class="badge bg-{{ $this->getStockStatusBadge($product) }}"
                                                        style="color: white !important;">
                                                        <i
                                                            class="fas fa-{{ $this->getStockStatus($product) === 'out_of_stock' ? 'exclamation-triangle' : ($this->getStockStatus($product) === 'low_stock' ? 'exclamation-circle' : 'check-circle') }} me-1"></i>
                                                        {{ $this->getStockStatusText($product) }}
                                                    </span>
                                                </div>

                                                <div class="d-flex align-items-center mb-3">
                                                    @if($product->product_image)
                                                        <img src="{{ Storage::url($product->product_image) }}"
                                                            alt="{{ $product->product_name }}" class="img-thumbnail me-3"
                                                            style="width: 60px; height: 60px; object-fit: cover;">
                                                    @else
                                                        <div class="bg-light d-flex align-items-center justify-content-center me-3"
                                                            style="width: 60px; height: 60px; border-radius: 4px;">
                                                            <i class="fas fa-image text-muted fa-2x"></i>
                                                        </div>
                                                    @endif
                                                    <div class="flex-grow-1">
                                                        <h6 class="mb-1 fw-bold">{{ $product->product_name }}</h6>
                                                        <small class="text-muted">{{ $product->product_code }}</small>
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <div class="col-6">
                                                        <small class="text-muted d-block">Supplier</small>
                                                        <strong>{{ $product->supplier->name }}</strong>
                                                        @if($product->supplier->company)
                                                            <br><small class="text-muted">{{ $product->supplier->company }}</small>
                                                        @endif
                                                    </div>
                                                    <div class="col-6">
                                                        <small class="text-muted d-block">Current Stock</small>
                                                        <span
                                                            class="badge bg-{{ $product->product_stock <= 0 ? 'danger' : ($product->product_stock <= ($product->supplier->low_stock_threshold ?? 10) ? 'warning' : 'success') }}"
                                                            style="color: white !important;">
                                                            {{ $product->product_stock }}
                                                        </span>
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <div class="col-6">
                                                        <small class="text-muted d-block">Threshold</small>
                                                        <span class="badge bg-info" style="color: white !important;">
                                                            {{ $product->supplier->low_stock_threshold ?? 10 }}
                                                        </span>
                                                    </div>
                                                    <div class="col-6">
                                                        <small class="text-muted d-block">Last Updated</small>
                                                        <small
                                                            style="color: black !important;">{{ $product->updated_at->format('M j, Y') }}</small>
                                                    </div>
                                                </div>

                                                <div class="d-flex gap-2">
                                                    <button type="button" class="btn btn-warning flex-fill"
                                                        wire:click="notifySupplier({{ $product->id }})"
                                                        style="white-space: nowrap;">
                                                        <i class="fas fa-paper-plane me-1" style="color: white;"></i> <span
                                                            style="color: white;">Notify</span>
                                                    </button>
                                                    <a href="{{ route('admin.products') }}?edit={{ $product->id }}"
                                                        class="btn btn-info flex-fill" style="white-space: nowrap;">
                                                        <i class="fas fa-edit me-1"></i> Edit
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Pagination -->
                                <div
                                    class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-3 px-3 py-2">
                                    <div class="mb-2 mb-md-0">
                                        <p class="text-muted mb-0 small">
                                            Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of
                                            {{ $products->total() }} results
                                        </p>
                                    </div>
                                    <div class="d-flex justify-content-center">
                                        {{ $products->links() }}
                                    </div>
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No products found</h5>
                                    <p class="text-muted">
                                        @if($search || $filterStatus !== 'all')
                                            No products match your current filters. Try adjusting your search criteria.
                                        @else
                                            No products with suppliers found. Add suppliers to products to enable stock
                                            tracking.
                                        @endif
                                    </p>
                                    @if($search || $filterStatus !== 'all')
                                        <button type="button" class="btn btn-primary" wire:click="clearFilters">
                                            <i class="fas fa-times"></i> Clear Filters
                                        </button>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Small Box Icon Positioning */
        .small-box {
            position: relative;
            overflow: hidden;
            border-radius: 0.375rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        .small-box .icon {
            position: absolute;
            top: 20%;
            right: 10px;
            z-index: 0;
            font-size: 60px;
            color: rgba(0, 0, 0, 0.15);
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            transform: translateY(-50%);
        }

        .small-box .inner {
            position: relative;
            z-index: 1;
            padding-right: 35px;
        }

        .small-box .icon i {
            font-size: 60px;
            line-height: 1;
        }

        /* Responsive Design */
        @media (max-width: 991.98px) {
            .small-box .inner h3 {
                font-size: 1.5rem;
            }

            .small-box .inner p {
                font-size: 0.9rem;
            }

            .small-box .icon {
                font-size: 50px;
                width: 50px;
                height: 50px;
                right: 8px;
                top: 50%;
                transform: translateY(-50%);
            }

            .small-box .inner {
                padding-right: 80px;
            }

            .small-box .icon i {
                font-size: 70px;
            }

            .card-body {
                padding: 1rem;
            }

            .btn-group .btn {
                font-size: 0.8rem;
                padding: 0.25rem 0.5rem;
            }
        }

        @media (max-width: 575.98px) {
            .small-box {
                margin-bottom: 1rem;
            }

            .small-box .inner {
                padding: 1rem;
            }

            .small-box .inner h3 {
                font-size: 1.25rem;
            }

            .small-box .icon {
                font-size: 40px;
                width: 40px;
                height: 40px;
                right: 5px;
                top: 50%;
                transform: translateY(-50%);
            }

            .small-box .inner {
                padding-right: 70px;
            }

            .small-box .icon i {
                font-size: 60px;
            }

            .card-header h3 {
                font-size: 1.1rem;
            }

            .btn {
                font-size: 0.8rem;
                padding: 0.375rem 0.75rem;
            }

            .badge {
                font-size: 0.7rem;
            }
        }

        /* Table Styling */
        .table-responsive {
            border-radius: 0.375rem;
        }

        .table thead th {
            border-top: none;
            font-weight: 600;
        }

        /* Card Hover Effects */
        .card.mb-3 {
            transition: all 0.2s ease-in-out;
        }

        .card.mb-3:hover {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        /* Border Colors */
        .border-danger {
            border-color: #dc3545 !important;
        }

        .border-warning {
            border-color: #ffc107 !important;
        }

        /* Checkbox Styling */
        .form-check-input {
            margin-top: 0.25rem;
        }

        .form-check-label {
            margin-left: 0.5rem;
            font-weight: 500;
        }

        /* Card Header Styling */
        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }

        .card-title {
            color: #495057;
            font-weight: 600;
        }

        /* Table Improvements */
        .table th {
            font-weight: 600;
            font-size: 0.9rem;
            padding: 1rem 0.75rem;
        }

        .table td {
            padding: 0.75rem;
            vertical-align: middle;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(0, 0, 0, .05);
        }

        /* Badge Improvements */
        .badge {
            font-size: 0.8rem;
            font-weight: 500;
        }

        /* Table Warning Background - Match Sidebar Color */
        .table-warning {
            background-color: #87ceeb !important;
        }

        /* Button Improvements */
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

        /* Input Group Improvements */
        .input-group-text {
            background-color: #e9ecef;
            border-color: #ced4da;
        }

        /* Form Select Improvements */
        .form-select {
            border-radius: 0.375rem;
        }

        /* Alert Improvements */
        .alert {
            border: none;
            border-radius: 0.5rem;
        }

        /* Button Text Color */
        .btn-outline-secondary {
            color: white !important;
            border-color: #6c757d;
            background-color: #6c757d;
        }

        .btn-outline-secondary:hover {
            color: white !important;
            background-color: #5a6268;
            border-color: #545b62;
        }
    </style>

    <script>
        // Listen for alert events - using the same pattern as suppliers index
        document.addEventListener('livewire:navigated', function () {
            console.log('Setting up alert listener on livewire:navigated');

            Livewire.on('alert', (e) => {
                console.log('Alert event received:', e);
                const { title, message, type } = e;

                console.log('Alert details - Title:', title, 'Message:', message, 'Type:', type);

                // Try SweetAlert2 first, fallback to native alert
                if (typeof Swal !== 'undefined') {
                    console.log('SweetAlert2 is available, showing popup...');
                    Swal.fire({
                        title: title,
                        icon: type,
                        text: message,
                        showConfirmButton: true,
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#28a745',
                        showCloseButton: false,
                        showCancelButton: false,
                        allowOutsideClick: true,
                        allowEscapeKey: true
                    });
                } else {
                    console.log('SweetAlert2 not available, using native alert');
                    alert(title + ': ' + message);
                }
            });
        });

        // Also add listener on livewire:init
        document.addEventListener('livewire:init', function () {
            console.log('Setting up alert listener on livewire:init');

            Livewire.on('alert', (e) => {
                console.log('Alert event received (init):', e);
                const { title, message, type } = e;

                if (typeof Swal !== 'undefined') {
                    console.log('SweetAlert2 is available (init), showing popup...');
                    Swal.fire({
                        title: title,
                        icon: type,
                        text: message,
                        showConfirmButton: true,
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#28a745',
                        showCloseButton: false,
                        showCancelButton: false,
                        allowOutsideClick: true,
                        allowEscapeKey: true
                    });
                } else {
                    console.log('SweetAlert2 not available (init), using native alert');
                    alert(title + ': ' + message);
                }
            });
        });

    </script>

    <!-- Email Notification Modal -->
    <!-- Email Notification Modal -->
    @if($showEmailModal)
        <div class="modal fade show" style="display: block; background-color: rgba(0,0,0,0.5);" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-warning text-white">
                        <h4 class="modal-title">
                            <i class="fas fa-envelope me-2"></i>Send Email Notification
                        </h4>
                        <button type="button" class="btn-close btn-close-white" wire:click="closeEmailModal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-info-circle me-1"></i>Notification Details
                                </h6>
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <div class="row mb-2">
                                            <div class="col-4"><strong>Supplier:</strong></div>
                                            <div class="col-8">{{ $supplierName }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-4"><strong>Email:</strong></div>
                                            <div class="col-8">
                                                <!-- Input field for custom email -->
                                                <input type="email" class="form-control" wire:model="supplierEmail"
                                                    placeholder="Enter supplier's email">
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-4"><strong>Product:</strong></div>
                                            <div class="col-8">{{ $productName }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-4"><strong>Current Stock:</strong></div>
                                            <div class="col-8">
                                                <span class="badge bg-{{ $currentStock <= 0 ? 'danger' : 'warning' }}"
                                                    style="color: white !important;">
                                                    {{ $currentStock }} units
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-edit me-1"></i>Email Content
                                </h6>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Subject:</label>
                                    <input type="text" class="form-control" wire:model="emailSubject" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3">
                            <label class="form-label fw-bold">Email Message:</label>
                            <div class="card">
                                <div class="card-body"
                                    style="max-height: 300px; overflow-y: auto; background-color: #f8f9fa;">
                                    <pre
                                        style="white-space: pre-wrap; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-size: 14px; line-height: 1.5; margin: 0;">{{ $emailMessage }}</pre>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary me-2" wire:click="closeEmailModal">
                            <i class="fas fa-times me-1"></i>Cancel
                        </button>
                        <button type="button" class="btn btn-warning" wire:click="sendEmailNotification"
                            wire:loading.attr="disabled" wire:target="sendEmailNotification">
                            <div wire:loading wire:target="sendEmailNotification">
                                <span class="spinner-border spinner-border-sm me-2"></span>Sending...
                            </div>
                            <div wire:loading.remove wire:target="sendEmailNotification">
                                <i class="fas fa-paper-plane me-1"></i>Send Email Notification
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

</div>