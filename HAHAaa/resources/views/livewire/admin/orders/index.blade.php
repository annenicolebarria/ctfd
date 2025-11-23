<div class="apple-orders-container">
    @if (session()->has('success'))
        <div class="apple-alert apple-alert-success">
            <div class="apple-alert-content">
                <svg class="apple-alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div class="apple-alert-text">
                    <strong>Success!</strong> {{ session('success') }}
                </div>
            </div>
            <button type="button" class="apple-alert-close" onclick="this.parentElement.remove()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    <!-- Header Section -->
    <div class="apple-page-header">
        <div class="apple-page-title">
            <h1>Orders Management</h1>
            <p class="apple-page-subtitle">Manage and track all customer orders</p>
        </div>
        <div class="apple-page-stats">
            <div class="apple-stat-card">
                <div class="apple-stat-value">{{ $orders->total() }}</div>
                <div class="apple-stat-label">Total Orders</div>
            </div>
            <div class="apple-stat-card">
                <div class="apple-stat-value">₱{{ number_format($grandTotal, 0) }}</div>
                <div class="apple-stat-label">Grand Total</div>
            </div>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="apple-filters-section">
        <div class="apple-filters-row">
            <div class="apple-search-container">
                <svg class="apple-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <circle cx="11" cy="11" r="8" />
                    <path d="m21 21-4.35-4.35" />
                </svg>
                <input type="search" class="apple-search-input" placeholder="Search orders, customers, or products..."
                    wire:model.live.debounce.300ms="search">
            </div>

            <div class="apple-filter-controls">
                <div class="apple-select-container">
                    <select wire:model.live="filterStatus" class="apple-select">
                        <option value="All">All Status</option>
                        <option value="Pending">Pending</option>
                        <option value="Processing Order">Processing</option>
                        <option value="To Deliver">To Deliver</option>
                        <option value="Delivered">Delivered</option>
                        <option value="Paid">Paid</option>
                        <option value="Complete">Complete</option>
                    </select>
                    <svg class="apple-select-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <polyline points="6,9 12,15 18,9" />
                    </svg>
                </div>

                <div class="apple-select-container">
                    <select wire:model.live="perPage" class="apple-select">
                        <option value="5">5 per page</option>
                        <option value="10">10 per page</option>
                        <option value="25">25 per page</option>
                        <option value="50">50 per page</option>
                    </select>
                    <svg class="apple-select-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <polyline points="6,9 12,15 18,9" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Orders Grid -->
    <div class="apple-orders-grid">
        @forelse ($orders as $order)
            <div class="apple-order-card" wire:key="order-{{ $order->id }}">
                <!-- Order Header -->
                <div class="apple-order-header">
                    <div class="apple-order-id">
                        <span class="apple-order-code">{{ $order->transaction_code }}</span>
                        <span class="apple-order-date">{{ $order->created_at->format('M d, Y h:i A') }}</span>
                    </div>
                    <div class="apple-order-status">
                        @php
                            $statusConfig = [
                                'Pending' => ['color' => '#ff9500', 'bg' => '#fff4e6'],
                                'Processing Order' => ['color' => '#007aff', 'bg' => '#e6f3ff'],
                                'To Deliver' => ['color' => '#5856d6', 'bg' => '#f0f0ff'],
                                'Delivered' => ['color' => '#34c759', 'bg' => '#e6ffe6'],
                                'Complete' => ['color' => '#30d158', 'bg' => '#e6ffe6'],
                                'Paid' => ['color' => '#30d158', 'bg' => '#e6ffe6'],
                                'Cancelled' => ['color' => '#ff3b30', 'bg' => '#ffe6e6'],
                            ];
                            $config = $statusConfig[$order->order_status] ?? ['color' => '#8e8e93', 'bg' => '#f2f2f7'];
                        @endphp
                        <span class="apple-status-badge"
                            style="color: {{ $config['color'] }}; background-color: {{ $config['bg'] }};">
                            {{ $order->order_status }}
                        </span>
                    </div>
                </div>

                <!-- Customer & Product Info -->
                <div class="apple-order-content">
                    <div class="apple-order-customer">
                        <div class="apple-customer-avatar">
                            {{ substr($order->user->name, 0, 1) }}
                        </div>
                        <div class="apple-customer-info">
                            <div class="apple-customer-name">{{ $order->user->name }}</div>
                            <div class="apple-customer-location">{{ $order->user->address }}</div>
                        </div>
                    </div>

                    <div class="apple-order-product">
                        <div class="apple-product-name">{{ $order->product->product_name }}</div>
                        <div class="apple-product-details">
                            <span class="apple-product-qty">Qty: {{ $order->order_quantity }}</span>
                            <span class="apple-product-price">₱{{ number_format($order->order_price, 2) }}</span>
                        </div>
                    </div>

                    <div class="apple-order-payment">
                        <div class="apple-payment-method">{{ $order->order_payment_method }}</div>
                        <div class="apple-order-total">₱{{ number_format($order->order_total_amount, 2) }}</div>
                    </div>

                    <!-- Courier Section -->
                    <div class="apple-courier-section">
                        <div class="apple-courier-header">
                            <svg class="apple-courier-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                            </svg>
                            <span class="apple-courier-title">Delivery Information</span>
                        </div>
                        <div class="apple-courier-details">
                            <div class="apple-courier-item">
                                <span class="apple-courier-label">Service:</span>
                                <span
                                    class="apple-courier-value {{ $order->courier ? 'apple-courier-assigned' : 'apple-courier-pending' }}">
                                    {{ $order->courier ?? 'Pending Assignment' }}
                                </span>
                            </div>
                            <div class="apple-courier-item">
                                <span class="apple-courier-label">Admin:</span>
                                <span
                                    class="apple-courier-value {{ $order->courierAdmin ? 'apple-courier-assigned' : 'apple-courier-pending' }}">
                                    {{ $order->courierAdmin->name ?? 'Pending Assignment' }}
                                </span>
                            </div>
                        </div>
                    </div>


                </div>
                <!-- Order Actions -->
                <div class="apple-order-actions">

                    {{-- PENDING --}}
                    @if($order->order_status === 'Pending')
                        <button class="apple-btn apple-btn-primary"
                            onclick="handleUpdateStatus({{ $order->id }}, 'processOrder')">
                            <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0..." />
                            </svg>
                            Process Order
                        </button>

                        {{-- PROCESSING --}}
                    @elseif($order->order_status === 'Processing Order')
                        <div class="text-muted fw-semibold">
                            Waiting for Goods Checker Confirmation...
                        </div>

                        {{-- Done --}}
                    @elseif($order->order_status === 'Ready for Packaging'

)
                        <a href="{{ route('admin.orders.couriers', ['order' => $order->id]) }}"
                            class="apple-btn apple-btn-secondary">
                            <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Assign Courier
                        </a>


                        {{-- TO DELIVER --}}
                    @elseif($order->order_status === 'To Deliver')
                        <button class="apple-btn apple-btn-warning"
                            onclick="handleUpdateStatus({{ $order->id }}, 'markAsShippedOut')">
                            <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 3h18v4H3zM3 7l1 13h16l1-13H3zM16 10l-4 4-4-4" />
                            </svg>
                            Mark Shipped Out
                        </button>

                        {{-- SHIPPED OUT --}}
                    @elseif($order->order_status === 'Shipped Out')
                        <button class="apple-btn apple-btn-success"
                            onclick="handleUpdateStatus({{ $order->id }}, 'markAsDelivered')">
                            <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            Mark Delivered
                        </button>

                        {{-- DELIVERED --}}
                    @elseif($order->order_status === 'Delivered')
                        <button class="apple-btn apple-btn-success"
                            onclick="handleUpdateStatus({{ $order->id }}, 'markAsPaid')">
                            <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2..." />
                            </svg>
                            Mark Paid
                        </button>

                        {{-- PAID --}}
                    @elseif($order->order_status === 'Paid')
                        <button class="apple-btn apple-btn-primary"
                            onclick="handleUpdateStatus({{ $order->id }}, 'markAsCompleted')">
                            <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Mark Completed
                        </button>
                    @endif

                    {{-- VIEW DETAILS --}}
                    <a href="{{ route('admin.orders.details', $order->id) }}" class="apple-btn apple-btn-outline">
                        <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5
                                        c4.478 0 8.268 2.943 9.542 7
                                        -1.274 4.057-5.064 7-9.542 7
                                        -4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        View Details
                    </a>
                </div>

            </div>
        @empty
            <div class="apple-empty-state">
                <div class="apple-empty-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                    </svg>
                </div>
                <h3 class="apple-empty-title">No orders found</h3>
                <p class="apple-empty-description">There are no orders matching your current filters.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($orders->hasPages())
        <div class="apple-pagination-container">
            {{ $orders->links() }}
        </div>
    @endif

    <!-- Cancel Order Modal -->
    <div class="modal fade" wire:ignore.self id="cancelModal" tabindex="-1" aria-labelledby="cancelModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content apple-modal">
                <div class="modal-header apple-modal-header">
                    <h5 class="modal-title" id="cancelModalLabel">Cancel Order</h5>
                    <button type="button" class="btn-close apple-modal-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body apple-modal-body">
                    <form wire:submit.prevent="cancelOrder">
                        <div class="apple-form-group">
                            <label for="cancelReason" class="apple-form-label">Reason for Cancellation</label>
                            <textarea wire:model="cancelReason" class="apple-form-textarea" id="cancelReason" rows="4"
                                placeholder="Please provide a reason for cancelling this order..." required></textarea>
                            @error('cancelReason') <span class="apple-form-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="apple-modal-actions">
                            <button type="button" class="apple-btn apple-btn-outline"
                                wire:click="closeCancelModal">Cancel</button>
                            <button type="submit" class="apple-btn apple-btn-danger">Confirm Cancellation</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Courier Modal -->
    <div class="modal fade" wire:ignore.self id="courierModal" tabindex="-1" aria-labelledby="courierModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content apple-modal">
                <form wire:submit.prevent="assignCourier">
                    <div class="modal-header apple-modal-header">
                        <h5 class="modal-title" id="courierModalLabel">Assign Courier</h5>
                        <button type="button" class="btn-close apple-modal-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body apple-modal-body">
                        <div class="apple-form-group">
                            <label for="courier" class="apple-form-label">Courier Service</label>
                            <div class="apple-select-container">
                                <select wire:model="courier" class="apple-select" id="courier" required>
                                    <option value="">Select Courier Service</option>
                                    <option value="LBC">LBC</option>
                                    <option value="J&T">J&T Express</option>
                                    <option value="Grab">Grab Express</option>
                                </select>
                                <svg class="apple-select-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <polyline points="6,9 12,15 18,9" />
                                </svg>
                            </div>
                            @error('courier') <span class="apple-form-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="apple-form-group">
                            <label for="courier_admin_id" class="apple-form-label">Courier Admin</label>
                            <div class="apple-select-container">
                                <select wire:model="courier_admin_id" class="apple-select" id="courier_admin_id"
                                    required>
                                    <option value="">Select Courier Admin</option>
                                    @foreach($courierAdmins as $admin)
                                        <option value="{{ $admin->id }}">{{ $admin->name }}</option>
                                    @endforeach
                                </select>
                                <svg class="apple-select-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <polyline points="6,9 12,15 18,9" />
                                </svg>
                            </div>
                            @error('courier_admin_id') <span class="apple-form-error">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="apple-modal-actions">
                        <button type="button" class="apple-btn apple-btn-outline"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="apple-btn apple-btn-primary">Assign Courier</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        /* Apple Design System for Orders */
        .apple-orders-container {
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'SF Pro Text', system-ui, sans-serif;
            background: #f5f5f7;
            min-height: 100vh;
            padding: 2rem;
        }

        /* Alert Styles */
        .apple-alert {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .apple-alert-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .apple-alert-content {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .apple-alert-icon {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        .apple-alert-close {
            background: none;
            border: none;
            color: inherit;
            cursor: pointer;
            padding: 0.25rem;
            border-radius: 6px;
            transition: background-color 0.2s ease;
        }

        .apple-alert-close:hover {
            background: rgba(0, 0, 0, 0.1);
        }

        .apple-alert-close svg {
            width: 16px;
            height: 16px;
        }

        /* Page Header */
        .apple-page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 2rem;
            gap: 2rem;
        }

        .apple-page-title h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1d1d1f;
            margin: 0 0 0.5rem 0;
            letter-spacing: -0.02em;
        }

        .apple-page-subtitle {
            font-size: 1.1rem;
            color: #86868b;
            margin: 0;
            font-weight: 400;
        }

        .apple-page-stats {
            display: flex;
            gap: 1rem;
        }

        .apple-stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 16px;
            text-align: center;
            min-width: 140px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.04);
        }

        .apple-stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: #007aff;
            margin-bottom: 0.25rem;
        }

        .apple-stat-label {
            font-size: 0.9rem;
            color: #86868b;
            font-weight: 500;
        }

        /* Filters Section */
        .apple-filters-section {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.04);
        }

        .apple-filters-row {
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .apple-search-container {
            position: relative;
            flex: 1;
            min-width: 300px;
        }

        .apple-search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            width: 20px;
            height: 20px;
            color: #86868b;
            pointer-events: none;
        }

        .apple-search-input {
            width: 100%;
            padding: 0.875rem 1rem 0.875rem 3rem;
            border: 2px solid #e5e5e7;
            border-radius: 12px;
            font-size: 1rem;
            background: #fbfbfd;
            transition: all 0.2s ease;
            font-family: inherit;
        }

        .apple-search-input:focus {
            outline: none;
            border-color: #007aff;
            background: white;
            box-shadow: 0 0 0 4px rgba(0, 122, 255, 0.1);
        }

        .apple-filter-controls {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .apple-select-container {
            position: relative;
        }

        .apple-select {
            appearance: none;
            background: #fbfbfd;
            border: 2px solid #e5e5e7;
            border-radius: 12px;
            padding: 0.875rem 2.5rem 0.875rem 1rem;
            font-size: 1rem;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.2s ease;
            min-width: 160px;
        }

        .apple-select:focus {
            outline: none;
            border-color: #007aff;
            background: white;
            box-shadow: 0 0 0 4px rgba(0, 122, 255, 0.1);
        }

        .apple-select-arrow {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: #86868b;
            pointer-events: none;
        }

        /* Orders Grid */
        .apple-orders-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .apple-order-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.04);
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            position: relative;
            overflow: hidden;
        }

        .apple-order-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        .apple-order-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f2f2f7;
        }

        .apple-order-code {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1d1d1f;
            display: block;
        }

        .apple-order-date {
            font-size: 0.9rem;
            color: #86868b;
            margin-top: 0.25rem;
            display: block;
        }

        .apple-status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .apple-order-content {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .apple-order-customer {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .apple-customer-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #007aff, #5856d6);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .apple-customer-name {
            font-size: 1rem;
            font-weight: 600;
            color: #1d1d1f;
        }

        .apple-customer-location {
            font-size: 0.9rem;
            color: #86868b;
            margin-top: 0.25rem;
        }

        .apple-order-product {
            background: #f2f2f7;
            padding: 1rem;
            border-radius: 12px;
        }

        .apple-product-name {
            font-size: 1rem;
            font-weight: 600;
            color: #1d1d1f;
            margin-bottom: 0.5rem;
        }

        .apple-product-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .apple-product-qty {
            font-size: 0.9rem;
            color: #86868b;
        }

        .apple-product-price {
            font-size: 1rem;
            font-weight: 600;
            color: #007aff;
        }

        .apple-order-payment {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 12px;
        }

        .apple-payment-method {
            font-size: 0.9rem;
            color: #86868b;
        }

        .apple-order-total {
            font-size: 1.25rem;
            font-weight: 700;
            color: #30d158;
        }

        .apple-order-rating {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .apple-rating-stars {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .apple-star {
            width: 16px;
            height: 16px;
            color: #d1d1d6;
        }

        .apple-star.filled {
            color: #ff9500;
        }

        .apple-rating-text {
            font-size: 0.9rem;
            color: #86868b;
            margin-left: 0.5rem;
        }

        /* Order Details Section */
        .apple-order-details {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 1rem;
            margin-top: 1rem;
        }

        .apple-detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.75rem;
            gap: 1rem;
        }

        .apple-detail-row:last-child {
            margin-bottom: 0;
        }

        .apple-detail-item {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
            flex: 1;
        }

        .apple-detail-label {
            font-size: 0.8rem;
            color: #86868b;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .apple-detail-value {
            font-size: 0.9rem;
            color: #1d1d1f;
            font-weight: 600;
        }

        .apple-text-muted {
            color: #86868b !important;
            font-weight: 400 !important;
            font-style: italic;
        }

        .apple-courier-name {
            color: #007aff !important;
            font-weight: 600 !important;
        }

        /* Dedicated Courier Section */
        .apple-courier-section {
            background: linear-gradient(135deg, #e3f2fd, #f0f8ff);
            border: 1px solid #bbdefb;
            border-radius: 12px;
            padding: 1rem;
            margin: 1rem 0;
        }

        .apple-courier-header {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.75rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #e3f2fd;
        }

        .apple-courier-icon {
            width: 18px;
            height: 18px;
            color: #1976d2;
            flex-shrink: 0;
        }

        .apple-courier-title {
            font-size: 0.9rem;
            font-weight: 600;
            color: #1976d2;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .apple-courier-details {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .apple-courier-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .apple-courier-label {
            font-size: 0.85rem;
            color: #424242;
            font-weight: 500;
        }

        .apple-courier-value {
            font-size: 0.9rem;
            font-weight: 600;
        }

        .apple-courier-assigned {
            color: #2e7d32;
            background: #e8f5e8;
            padding: 0.25rem 0.5rem;
            border-radius: 6px;
            border: 1px solid #c8e6c9;
        }

        .apple-courier-pending {
            color: #f57c00;
            background: #fff3e0;
            padding: 0.25rem 0.5rem;
            border-radius: 6px;
            border: 1px solid #ffcc02;
            font-style: italic;
        }

        .apple-order-actions {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
            padding-top: 1rem;
            border-top: 1px solid #f2f2f7;
        }

        /* Button Styles */
        .apple-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.25rem;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: inherit;
            white-space: nowrap;
        }

        .apple-btn-icon {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        .apple-btn-primary {
            background: #007aff;
            color: white;
        }

        .apple-btn-primary:hover {
            background: #0056cc;
            transform: translateY(-1px);
        }

        .apple-btn-secondary {
            background: #5856d6;
            color: white;
        }

        .apple-btn-secondary:hover {
            background: #4c4acf;
            transform: translateY(-1px);
        }

        .apple-btn-success {
            background: #30d158;
            color: white;
        }

        .apple-btn-success:hover {
            background: #28a745;
            transform: translateY(-1px);
        }

        .apple-btn-danger {
            background: #ff3b30;
            color: white;
        }

        .apple-btn-danger:hover {
            background: #d70015;
            transform: translateY(-1px);
        }

        .apple-btn-outline {
            background: transparent;
            color: #007aff;
            border: 2px solid #007aff;
        }

        .apple-btn-outline:hover {
            background: #007aff;
            color: white;
            transform: translateY(-1px);
        }

        /* Empty State */
        .apple-empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .apple-empty-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            color: #d1d1d6;
        }

        .apple-empty-icon svg {
            width: 100%;
            height: 100%;
        }

        .apple-empty-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1d1d1f;
            margin-bottom: 0.5rem;
        }

        .apple-empty-description {
            font-size: 1rem;
            color: #86868b;
            margin: 0;
        }

        /* Pagination */
        .apple-pagination-container {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
        }

        /* Modal Styles */
        .apple-modal {
            border: none;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
        }

        .apple-modal-header {
            border-bottom: 1px solid #f2f2f7;
            padding: 1.5rem;
        }

        .apple-modal-header .modal-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1d1d1f;
        }

        .apple-modal-close {
            background: #f2f2f7;
            border-radius: 50%;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .apple-modal-body {
            padding: 1.5rem;
        }

        .apple-form-group {
            margin-bottom: 1.5rem;
        }

        .apple-form-label {
            display: block;
            font-size: 1rem;
            font-weight: 600;
            color: #1d1d1f;
            margin-bottom: 0.5rem;
        }

        .apple-form-textarea {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e5e5e7;
            border-radius: 12px;
            font-size: 1rem;
            font-family: inherit;
            resize: vertical;
            transition: all 0.2s ease;
        }

        .apple-form-textarea:focus {
            outline: none;
            border-color: #007aff;
            box-shadow: 0 0 0 4px rgba(0, 122, 255, 0.1);
        }

        .apple-form-error {
            display: block;
            color: #ff3b30;
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }

        .apple-modal-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            padding: 1.5rem;
            border-top: 1px solid #f2f2f7;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .apple-orders-container {
                padding: 1rem;
            }

            .apple-page-header {
                flex-direction: column;
                gap: 1rem;
            }

            .apple-page-stats {
                width: 100%;
                justify-content: space-between;
            }

            .apple-filters-row {
                flex-direction: column;
                align-items: stretch;
            }

            .apple-search-container {
                min-width: auto;
            }

            .apple-filter-controls {
                justify-content: space-between;
            }

            .apple-orders-grid {
                grid-template-columns: 1fr;
            }

            .apple-order-actions {
                flex-direction: column;
            }

            .apple-btn {
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .apple-page-title h1 {
                font-size: 2rem;
            }

            .apple-stat-card {
                min-width: auto;
                flex: 1;
            }

            .apple-order-card {
                padding: 1rem;
            }

            .apple-detail-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }

            .apple-detail-item {
                width: 100%;
            }

            .apple-modal-actions {
                flex-direction: column;
            }
        }
    </style>

    <script>
        document.addEventListener('livewire:navigated', () => {
            Livewire.on('toastr', (event) => {
                const {
                    type
                    , message
                } = event.data;

                toastr[type](message, '', {
                    closeButton: true
                    , "progressBar": true
                    ,
                });
            });
        });
    </script>

    <script>
        document.addEventListener('livewire:navigated', () => {
            Livewire.on('alert', (event) => {
                const { title, type, message } = event.alerts;

                Swal.fire({
                    confirmButtonColor: '#0000FF',
                    confirmButtonText: 'Close',
                    title: title,
                    icon: type,
                    text: message
                });
            });
        });
    </script>

    <script>
        function handleUpdateStatus(id, status) {
            // Special case: verifyStock (no confirmation)
            if (status === 'verifyStock') {
                Swal.fire({
                    title: 'Verifying Stock & Generating Packing List...',
                    text: 'Checking goods stock... Please wait while we verify available items.',
                    icon: 'info',
                    showConfirmButton: false,
                    showCancelButton: false,
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                        Livewire.dispatch('verifyStock', { id });
                    }
                });

                // Listen for confirmation from Goods Checker
                Livewire.on('goodsCheckerConfirmed', (event) => {
                    Swal.close();
                    Swal.fire({
                        icon: 'success',
                        title: 'Goods Verified!',
                        text: 'Stock confirmed by Goods Checker. You can now assign a courier.',
                        timer: 2500,
                        showConfirmButton: false
                    });
                });

                return;
            }

            // Normal confirmation flow for other actions
            const statusTitle = {
                'processOrder': 'processOrder',
                'markAsDeliver': 'markAsDeliver',
                'markAsShippedOut': 'markAsShippedOut',
                'markAsDelivered': 'markAsDelivered',
                'markAsPaid': 'markAsPaid',
                'markAsCompleted': 'markAsCompleted'
            };

            const titles = {
                'processOrder': 'Process Order',
                'markAsDeliver': 'Deliver',
                'markAsShippedOut': 'Shipped Out',
                'markAsDelivered': 'Delivered',
                'markAsPaid': 'Paid',
                'markAsCompleted': 'Completed'
            };

            if (statusTitle[status]) {
                Swal.fire({
                    confirmButtonColor: '#0000FF',
                    confirmButtonText: `Yes, ${titles[status]} it!`,
                    showCancelButton: true,
                    showCloseButton: true,
                    title: titles[status],
                    icon: 'info',
                    text: `Are you sure you want to mark this order as ${titles[status]}?`
                }).then((result) => {
                    if (result.isConfirmed) {
                        Livewire.dispatch(statusTitle[status], { id });
                    }
                });
            }
        }
    </script>

    <script>
        document.addEventListener("livewire:navigated", function () {

            window.Echo.private(`cancel-order-{{ auth()->id() }}`)
                .listen('.cancel-order-event', (e) => {
                    Livewire.dispatch('cancelOrderByUser');
                });
            window.Echo.private(`repurchase-and-submit-rating-{{ auth()->id() }}`)
                .listen('.repurchase-and-submit-rating-event', (e) => {
                    Livewire.dispatch('repurchaseAndSubmitRating');
                });
            window.Echo.private(`place-order-{{ auth()->id() }}`)
                .listen('.place-order-event', (e) => {
                    Livewire.dispatch('placeOrderByUser');
                });
        });
    </script>

    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('openCancelModal', () => {
                new bootstrap.Modal(document.getElementById('cancelModal')).show();
            });
            Livewire.on('openCourierModal', (orderId) => {
                window.selectedOrderId = orderId;
                let modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('courierModal'));
                modal.show();
            });
            Livewire.on('closeModal', () => {
                let modalEl = document.getElementById('courierModal');
                let modal = bootstrap.Modal.getInstance(modalEl);
                if (modal) modal.hide();
                // Remove any lingering modal-backdrop
                document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                document.body.classList.remove('modal-open');
                document.body.style = '';
            });
        });
    </script>
    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('redirectToSales', () => {
                window.location.href = "{{ route('admin.product-sales') }}";
            });
        });
    </script>

</div>