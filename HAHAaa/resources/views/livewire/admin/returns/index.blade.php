<div class="apple-returns-container">
    <!-- Flash Messages -->
    @if (session('success'))
        <div class="apple-alert apple-alert-success">
            <div class="apple-alert-content">
                <svg class="apple-alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" class="apple-alert-close" onclick="this.parentElement.style.display='none'">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div class="apple-alert apple-alert-error">
            <div class="apple-alert-content">
                <svg class="apple-alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
            <button type="button" class="apple-alert-close" onclick="this.parentElement.style.display='none'">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @endif

    <!-- Header Section -->
    <div class="apple-page-header">
        <div class="apple-page-title">
            <h1 style="color: #111;">RETURN REQUESTS</h1>
            <p class="apple-page-subtitle">Manage and process customer return requests</p>
        </div>
        <div class="apple-page-stats">
            <div class="apple-stat-card">
                <div class="apple-stat-value">{{ $returns->total() }}</div>
                <div class="apple-stat-label">Total Returns</div>
            </div>
            <div class="apple-stat-card">
                <div class="apple-stat-value">{{ $returns->where('return_status', 'Pending')->count() }}</div>
                <div class="apple-stat-label">Pending</div>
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
                       placeholder="Search returns, customers, or products..." 
                       wire:model.live.debounce.300ms="search">
            </div>
            
            <div class="apple-filter-controls">
                <div class="apple-select-container">
                    <select wire:model.live="filterStatus" class="apple-select">
                        <option value="All">All Status</option>
                        <option value="Pending">Pending</option>
                        <option value="Approved">Approved</option>
                        <option value="Rejected">Rejected</option>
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
            </div>
        </div>
    </div>

    <!-- Returns Grid -->
    <div class="apple-returns-grid">
        @forelse($returns as $return)
        <div class="apple-return-card" wire:key="return-{{ $return->id }}">
            <!-- Return Header -->
            <div class="apple-return-header">
                <div class="apple-return-id">
                    <span class="apple-return-code">{{ $return->transaction_code }}</span>
                    <span class="apple-return-date">{{ $return->return_requested_at ? $return->return_requested_at->format('M d, Y h:i A') : 'N/A' }}</span>
                </div>
                <div class="apple-return-status">
                    <span class="apple-status-badge apple-status-{{ strtolower($return->return_status) }}">
                        @if($return->return_status === 'Pending')
                            <svg class="apple-status-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        @elseif($return->return_status === 'Approved')
                            <svg class="apple-status-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        @else
                            <svg class="apple-status-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        @endif
                        {{ strtoupper($return->return_status) }}
                    </span>
                </div>
            </div>

            <!-- Customer & Product Info -->
            <div class="apple-return-content">
                <div class="apple-return-customer">
                    <div class="apple-customer-avatar">
                        {{ substr($return->user->name, 0, 1) }}
                    </div>
                    <div class="apple-customer-info">
                        <div class="apple-customer-name">{{ $return->user->name }}</div>
                        <div class="apple-customer-email">{{ $return->user->email }}</div>
                    </div>
                </div>

                <div class="apple-return-product">
                    <div class="apple-product-name">{{ $return->product->product_name }}</div>
                    <div class="apple-product-details">
                        <span class="apple-product-qty">{{ $return->order_quantity }} PC(s)</span>
                        <span class="apple-product-price">₱{{ number_format($return->order_total_amount, 2) }}</span>
                    </div>
                </div>

                @if($return->return_reason)
                <div class="apple-return-reason">
                    <div class="apple-reason-label">Return Reason</div>
                    <div class="apple-reason-text">{{ Str::limit($return->return_reason, 120) }}</div>
                </div>
                @endif
            </div>

            <!-- Return Actions -->
            <div class="apple-return-actions">
                @if($return->return_status === 'Pending')
                    <button type="button" class="apple-btn apple-btn-primary" wire:click="processReturn({{ $return->id }})">
                        <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Process Request
                    </button>
                @else
                    <a href="{{ route('admin.returns.view', $return->id) }}" class="apple-btn apple-btn-info">
                        <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        View Details
                    </a>
                @endif
            </div>
        </div>
        @empty
        <div class="apple-empty-state">
            <div class="apple-empty-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                </svg>
            </div>
            <h3 class="apple-empty-title">No return requests found</h3>
            <p class="apple-empty-description">There are no return requests matching your current filters.</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($returns->hasPages())
    <div class="apple-pagination-container">
        {{ $returns->links() }}
    </div>
    @endif

    <!-- Process Return Modal -->
    @if($showProcessModal && $selectedOrder)
    <div class="apple-modal-overlay" wire:ignore.self>
        <div class="apple-modal">
            <div class="apple-modal-header">
                <h3 class="apple-modal-title">Process Return Request</h3>
                <button type="button" class="apple-modal-close" wire:click="$set('showProcessModal', false)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="apple-modal-body">
                <!-- Order Details -->
                <div class="apple-modal-section">
                    <h4 class="apple-section-title">Order Details</h4>
                    <div class="apple-details-grid">
                        <div class="apple-detail-item">
                            <span class="apple-detail-label">Transaction Code</span>
                            <span class="apple-detail-value">{{ $selectedOrder->transaction_code }}</span>
                        </div>
                        <div class="apple-detail-item">
                            <span class="apple-detail-label">Customer</span>
                            <span class="apple-detail-value">{{ $selectedOrder->user->name }}</span>
                        </div>
                        <div class="apple-detail-item">
                            <span class="apple-detail-label">Email</span>
                            <span class="apple-detail-value">{{ $selectedOrder->user->email }}</span>
                        </div>
                        <div class="apple-detail-item">
                            <span class="apple-detail-label">Product</span>
                            <span class="apple-detail-value">{{ $selectedOrder->product->product_name }}</span>
                        </div>
                        <div class="apple-detail-item">
                            <span class="apple-detail-label">Quantity</span>
                            <span class="apple-detail-value">{{ $selectedOrder->order_quantity }}</span>
                        </div>
                        <div class="apple-detail-item">
                            <span class="apple-detail-label">Total Amount</span>
                            <span class="apple-detail-value">₱{{ number_format($selectedOrder->order_total_amount, 2) }}</span>
                        </div>
                    </div>
                </div>
                
                <!-- Return Details -->
                <div class="apple-modal-section">
                    <h4 class="apple-section-title">Return Details</h4>
                    <div class="apple-detail-item">
                        <span class="apple-detail-label">Requested At</span>
                        <span class="apple-detail-value">{{ $selectedOrder->return_requested_at->format('M d, Y h:i A') }}</span>
                    </div>
                    @if($selectedOrder->return_reason)
                    <div class="apple-reason-section">
                        <span class="apple-detail-label">Reason</span>
                        <div class="apple-reason-box">
                            {{ $selectedOrder->return_reason }}
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Processing Note -->
                <div class="apple-modal-section">
                    <h4 class="apple-section-title">Processing Note <span class="apple-required">*</span></h4>
                    <div class="apple-textarea-container">
                        <textarea class="apple-textarea @error('processingNote') apple-input-error @enderror" 
                                  id="processingNote" 
                                  wire:model="processingNote" 
                                  rows="4" 
                                  placeholder="Enter your processing note here..."></textarea>
                        @error('processingNote') 
                            <div class="apple-error-message">{{ $message }}</div> 
                        @enderror
                    </div>
                </div>
            </div>
            <div class="apple-modal-footer">
                <button type="button" class="apple-btn apple-btn-secondary" wire:click="$set('showProcessModal', false)">
                    <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Cancel
                </button>
                <button type="button" class="apple-btn apple-btn-danger" wire:click="rejectReturn">
                    <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Reject Return
                </button>
                <button type="button" class="apple-btn apple-btn-success" wire:click="approveReturn">
                    <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Approve Return
                </button>
            </div>
        </div>
    </div>
    @endif

    <style>
    /* Apple Design System for Returns */
    .apple-returns-container {
        font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'SF Pro Text', system-ui, sans-serif;
        background: #f5f5f7;
        min-height: 100vh;
        padding: 2rem;
    }

    /* Alerts */
    .apple-alert {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 1.5rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(0, 0, 0, 0.04);
    }

    .apple-alert-success {
        background: linear-gradient(135deg, #e6ffe6, #f0fff0);
        border-color: #c3e6c9;
        color: #2e7d32;
    }

    .apple-alert-error {
        background: linear-gradient(135deg, #ffebee, #ffcdd2);
        border-color: #ffcdd2;
        color: #d32f2f;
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

    /* Returns Grid */
    .apple-returns-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .apple-return-card {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(0, 0, 0, 0.04);
        transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        position: relative;
        overflow: hidden;
    }

    .apple-return-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }

    .apple-return-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #f2f2f7;
    }

    .apple-return-code {
        font-size: 1.1rem;
        font-weight: 600;
        color: #1d1d1f;
        display: block;
    }

    .apple-return-date {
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

    .apple-status-pending {
        color: #007aff;
        background: #e6f3ff;
        border: 1px solid #b3d9ff;
    }

    .apple-status-approved {
        color: #30d158;
        background: #e6ffe6;
        border: 1px solid #c3e6c9;
    }

    .apple-status-rejected {
        color: #ff3b30;
        background: #ffebee;
        border: 1px solid #ffcdd2;
    }

    .apple-status-icon {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .apple-return-content {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .apple-return-customer {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .apple-customer-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #007aff, #0056cc);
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

    .apple-return-product {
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

    .apple-return-reason {
        background: linear-gradient(135deg, #e6f3ff, #b3d9ff);
        border: 1px solid #007aff;
        border-radius: 12px;
        padding: 1rem;
    }

    .apple-reason-label {
        font-size: 0.8rem;
        color: #007aff;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
    }

    .apple-reason-text {
        font-size: 0.9rem;
        color: #1d1d1f;
        line-height: 1.4;
    }

    .apple-return-actions {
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
        color: white;
        transform: translateY(-1px);
    }

    .apple-btn-info {
        background: #007aff;
        color: white;
    }

    .apple-btn-info:hover {
        background: #0056cc;
        color: white;
        transform: translateY(-1px);
    }

    .apple-btn-success {
        background: #30d158;
        color: white;
    }

    .apple-btn-success:hover {
        background: #28a745;
        color: white;
        transform: translateY(-1px);
    }

    .apple-btn-danger {
        background: #ff3b30;
        color: white;
    }

    .apple-btn-danger:hover {
        background: #d32f2f;
        color: white;
        transform: translateY(-1px);
    }

    .apple-btn-secondary {
        background: #8e8e93;
        color: white;
    }

    .apple-btn-secondary:hover {
        background: #6d6d70;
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
    .apple-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        padding: 1rem;
    }

    .apple-modal {
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        max-width: 600px;
        width: 100%;
        max-height: 90vh;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .apple-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem 2rem;
        border-bottom: 1px solid #f2f2f7;
        background: #f8f9fa;
    }

    .apple-modal-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #1d1d1f;
        margin: 0;
    }

    .apple-modal-close {
        background: none;
        border: none;
        cursor: pointer;
        padding: 0.5rem;
        border-radius: 8px;
        transition: background-color 0.2s ease;
    }

    .apple-modal-close:hover {
        background: rgba(0, 0, 0, 0.1);
    }

    .apple-modal-close svg {
        width: 20px;
        height: 20px;
        color: #86868b;
    }

    .apple-modal-body {
        padding: 2rem;
        overflow-y: auto;
        flex: 1;
    }

    .apple-modal-section {
        margin-bottom: 2rem;
    }

    .apple-section-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #1d1d1f;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .apple-required {
        color: #ff3b30;
    }

    .apple-details-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }

    .apple-detail-item {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .apple-detail-label {
        font-size: 0.8rem;
        color: #86868b;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .apple-detail-value {
        font-size: 1rem;
        color: #1d1d1f;
        font-weight: 500;
    }

    .apple-reason-section {
        margin-top: 1rem;
    }

    .apple-reason-box {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 1rem;
        margin-top: 0.5rem;
        font-size: 0.9rem;
        color: #1d1d1f;
        line-height: 1.5;
    }

    .apple-textarea-container {
        margin-top: 0.5rem;
    }

    .apple-textarea {
        width: 100%;
        padding: 1rem;
        border: 2px solid #e5e5e7;
        border-radius: 12px;
        font-size: 1rem;
        font-family: inherit;
        background: #fbfbfd;
        transition: all 0.2s ease;
        resize: vertical;
        min-height: 100px;
    }

    .apple-textarea:focus {
        outline: none;
        border-color: #007aff;
        background: white;
        box-shadow: 0 0 0 4px rgba(0, 122, 255, 0.1);
    }

    .apple-input-error {
        border-color: #ff3b30;
    }

    .apple-error-message {
        color: #ff3b30;
        font-size: 0.8rem;
        margin-top: 0.5rem;
    }

    .apple-modal-footer {
        display: flex;
        gap: 1rem;
        padding: 1.5rem 2rem;
        border-top: 1px solid #f2f2f7;
        background: #f8f9fa;
        justify-content: flex-end;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .apple-returns-container {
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
        
        .apple-returns-grid {
            grid-template-columns: 1fr;
        }
        
        .apple-return-actions {
            flex-direction: column;
        }
        
        .apple-btn {
            justify-content: center;
        }

        .apple-modal {
            margin: 1rem;
            max-height: calc(100vh - 2rem);
        }

        .apple-modal-header,
        .apple-modal-body,
        .apple-modal-footer {
            padding: 1rem;
        }

        .apple-details-grid {
            grid-template-columns: 1fr;
        }

        .apple-modal-footer {
            flex-direction: column;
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
        
        .apple-return-card {
            padding: 1rem;
        }
    }
    </style>
</div>
