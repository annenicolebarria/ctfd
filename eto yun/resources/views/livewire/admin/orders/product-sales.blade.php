<div class="apple-sales-container">
    <!-- Header Section -->
    <div class="apple-page-header">
        <div class="apple-page-title">
            <h1 style="color: #111;">PRODUCT SALES</h1>
            <p class="apple-page-subtitle">Track and analyze all completed sales transactions</p>
        </div>
        <div class="apple-page-stats">
            <div class="apple-stat-card">
                <div class="apple-stat-value">{{ $orders->total() }}</div>
                <div class="apple-stat-label">Total Sales</div>
            </div>
            <div class="apple-stat-card">
                <div class="apple-stat-value">₱{{ number_format($grandTotal, 0) }}</div>
                <div class="apple-stat-label">Revenue</div>
            </div>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="apple-filters-section">
        <div class="apple-filters-row">
            <div class="apple-search-container">
                <svg class="apple-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.35-4.35"/>
                </svg>
                <input type="search" 
                       class="apple-search-input" 
                       placeholder="Search transactions, customers, or products..." 
                       wire:model.live.debounce.300ms="search">
            </div>
            
            <div class="apple-filter-controls">
                <div class="apple-select-container">
                    <select wire:model.live="date_filter" class="apple-select">
                        <option value="All">All Time</option>
                        <option value="Today">Today</option>
                        <option value="Yesterday">Yesterday</option>
                        <option value="This week">This Week</option>
                        <option value="Last week">Last Week</option>
                        <option value="This month">This Month</option>
                        <option value="Last month">Last Month</option>
                        <option value="This year">This Year</option>
                        <option value="Last year">Last Year</option>
                    </select>
                    <svg class="apple-select-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <polyline points="6,9 12,15 18,9"/>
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
                        <polyline points="6,9 12,15 18,9"/>
                    </svg>
                </div>

                <div class="apple-select-container">
                    <input type="date" class="apple-select" wire:model.live="startDate" placeholder="Start Date">
                </div>
                <div class="apple-select-container">
                    <input type="date" class="apple-select" wire:model.live="endDate" placeholder="End Date">
                </div>

                <button class="apple-btn apple-btn-primary" wire:click="downloadSalesByDateRange">
                    <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Download by Date Range
                </button>
            </div>
        </div>
    </div>

    <!-- Sales Grid -->
    <div class="apple-sales-grid">
        @forelse ($orders as $order)
        <div class="apple-sale-card" wire:key="sale-{{ $order->id }}">
            <!-- Sale Header -->
            <div class="apple-sale-header">
                <div class="apple-sale-id">
                    <span class="apple-sale-code">{{ $order->transaction_code }}</span>
                    <span class="apple-sale-date">{{ $order->created_at->format('M d, Y h:i A') }}</span>
                </div>
                <div class="apple-sale-status">
                    <span class="apple-status-badge apple-status-paid">
                        <svg class="apple-status-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        PAID
                    </span>
                </div>
            </div>

            <!-- Customer & Product Info -->
            <div class="apple-sale-content">
                <div class="apple-sale-customer">
                    <div class="apple-customer-avatar">
                        {{ substr($order->user->name, 0, 1) }}
                    </div>
                    <div class="apple-customer-info">
                        <div class="apple-customer-name">{{ $order->user->name }}</div>
                        <div class="apple-customer-email">{{ $order->user->email }}</div>
                    </div>
                </div>

                <div class="apple-sale-product">
                    <div class="apple-product-name">{{ $order->product->product_name }}</div>
                    <div class="apple-product-details">
                        <span class="apple-product-qty">{{ $order->order_quantity }} PC(s)</span>
                        <span class="apple-product-price">₱{{ number_format($order->order_price, 2) }}</span>
                    </div>
                </div>

                <div class="apple-sale-payment">
                    <div class="apple-payment-method">{{ $order->order_payment_method }}</div>
                    <div class="apple-sale-total">₱{{ number_format($order->order_total_amount, 2) }}</div>
                </div>
            </div>

            <!-- Sale Actions -->
            <div class="apple-sale-actions">
                @php
                    $sof = \App\Models\SalesHistory::where('order_id', $order->id)->first();
                @endphp
                
                @if($sof && $order->order_status === 'Paid')
                    <a href="{{ route('admin.product-sales.sof-pdf', $order->id) }}" 
                       class="apple-btn apple-btn-success" 
                       target="_blank">
                        <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Download SOF PDF
                    </a>
                @else
                    <span class="apple-btn apple-btn-disabled">
                        <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636M5.636 18.364l12.728-12.728"/>
                        </svg>
                        SOF Not Available
                    </span>
                @endif
            </div>
        </div>
        @empty
        <div class="apple-empty-state">
            <div class="apple-empty-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <h3 class="apple-empty-title">No sales found</h3>
            <p class="apple-empty-description">There are no sales matching your current filters.</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($orders->hasPages())
    <div class="apple-pagination-container">
        {{ $orders->links() }}
    </div>
    @endif

    <style>
    /* Apple Design System for Sales */
    .apple-sales-container {
        font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'SF Pro Text', system-ui, sans-serif;
        background: #f5f5f7;
        min-height: 100vh;
        padding: 2rem;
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
        color: #30d158;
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
        align-items: center;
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

    /* Sales Grid */
    .apple-sales-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .apple-sale-card {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(0, 0, 0, 0.04);
        transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        position: relative;
        overflow: hidden;
    }

    .apple-sale-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }

    .apple-sale-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #f2f2f7;
    }

    .apple-sale-code {
        font-size: 1.1rem;
        font-weight: 600;
        color: #1d1d1f;
        display: block;
    }

    .apple-sale-date {
        font-size: 0.9rem;
        color: #86868b;
        margin-top: 0.25rem;
        display: block;
    }

    .apple-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .apple-status-paid {
        color: #30d158;
        background: #e6ffe6;
        border: 1px solid #c3e6c9;
    }

    .apple-status-icon {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .apple-sale-content {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .apple-sale-customer {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .apple-customer-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #30d158, #34c759);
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

    .apple-customer-email {
        font-size: 0.9rem;
        color: #86868b;
        margin-top: 0.25rem;
    }

    .apple-sale-product {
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

    .apple-sale-payment {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem;
        background: linear-gradient(135deg, #e6ffe6, #f0fff0);
        border-radius: 12px;
        border: 1px solid #c3e6c9;
    }

    .apple-payment-method {
        font-size: 0.9rem;
        color: #86868b;
    }

    .apple-sale-total {
        font-size: 1.25rem;
        font-weight: 700;
        color: #30d158;
    }

    .apple-sale-actions {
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

    .apple-btn-success {
        background: #30d158;
        color: white;
    }

    .apple-btn-success:hover {
        background: #28a745;
        transform: translateY(-1px);
    }

    .apple-btn-disabled {
        background: #f2f2f7;
        color: #86868b;
        cursor: not-allowed;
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

    /* Responsive Design */
    @media (max-width: 768px) {
        .apple-sales-container {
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
        
        .apple-sales-grid {
            grid-template-columns: 1fr;
        }
        
        .apple-sale-actions {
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
        
        .apple-sale-card {
            padding: 1rem;
        }
    }
    </style>
</div> 