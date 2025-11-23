<div class="apple-returns-container">
    <!-- Header Section -->
    <div class="apple-page-header">
        <div class="apple-page-title">
            <h1>Return Requests</h1>
            <p class="apple-page-subtitle">Manage and process customer return requests</p>
        </div>
        <div class="apple-page-stats">
            <div class="apple-stat-card">
                <div class="apple-stat-value">{{ $returns->total() }}</div>
                <div class="apple-stat-label">Total Requests</div>
            </div>
            <div class="apple-stat-card">
                <div class="apple-stat-value">{{ $returns->where('return_status', 'Pending')->count() }}</div>
                <div class="apple-stat-label">Pending</div>
            </div>
            <div class="apple-stat-card">
                <button wire:click="testProcessReturn" class="apple-btn apple-btn-primary" style="margin-top: 10px;">
                    Test Livewire
                </button>
                <button onclick="testDirectCall()" class="apple-btn apple-btn-secondary" style="margin-top: 10px;">
                    Test Direct Call
                </button>
                <button wire:click="forceOpenModal" class="apple-btn apple-btn-warning" style="margin-top: 10px;">
                    Force Open Modal
                </button>
                <button wire:click="testProcessReturnWithId(14)" class="apple-btn apple-btn-danger" style="margin-top: 10px;">
                    Test Process ID 14
                </button>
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
                       placeholder="Search by transaction code, customer, or product..." 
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
                        <option value="10">10 per page</option>
                        <option value="25">25 per page</option>
                        <option value="50">50 per page</option>
                        <option value="100">100 per page</option>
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
        @if($returns->count() == 0)
            <div class="apple-empty-state">
                <div class="apple-empty-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="apple-empty-title">No return requests found</h3>
                <p class="apple-empty-description">There are no return requests matching your current filters.</p>
            </div>
        @endif
        
        @forelse ($returns as $return)
        <div class="apple-return-card" wire:key="return-{{ $return->id }}-{{ $return->return_status }}">
            <!-- Return Header -->
            <div class="apple-return-header">
                <div class="apple-return-id">
                    <span class="apple-return-code">{{ $return->transaction_code }}</span>
                    <span class="apple-return-date">{{ $return->return_requested_at->format('M d, Y h:i A') }}</span>
                </div>
                <div class="apple-return-status">
                    @if($return->return_status === 'Pending')
                        <span class="apple-status-badge apple-status-pending">
                            <svg class="apple-status-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12,6 12,12 16,14"/>
                            </svg>
                            PENDING
                        </span>
                    @elseif($return->return_status === 'Approved')
                        <span class="apple-status-badge apple-status-approved">
                            <svg class="apple-status-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            APPROVED
                        </span>
                    @else
                        <span class="apple-status-badge apple-status-rejected">
                            <svg class="apple-status-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="15" y1="9" x2="9" y2="15"/>
                                <line x1="9" y1="9" x2="15" y2="15"/>
                            </svg>
                            REJECTED
                        </span>
                    @endif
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
                    <div class="apple-reason-label">Return Reason:</div>
                    <div class="apple-reason-text">@strlimit($return->return_reason, 100)</div>
                </div>
                @endif
            </div>

            <!-- Return Actions -->
            <div class="apple-return-actions">
                @if($return->return_status === 'Pending')
                    <button wire:click.stop="processReturn({{ $return->id }})" 
                            onclick="console.log('Process Request button clicked for order {{ $return->id }}');"
                            class="apple-btn apple-btn-primary"
                            type="button"
                            id="process-btn-{{ $return->id }}"
                            data-order-id="{{ $return->id }}">
                        <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Process Request
                    </button>
                @else
                    <a href="{{ route('admin.returns.view', $return->id) }}" 
                       class="apple-btn apple-btn-secondary">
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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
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
    <div class="apple-modal-overlay" 
         id="processReturnModal"
         style="display: {{ $showProcessModal && $selectedOrder ? 'flex' : 'none' }}; z-index: 9999;" 
         wire:ignore.self>
         
    <!-- Debug Info -->
    <div style="position: fixed; top: 10px; right: 10px; background: #000; color: #fff; padding: 10px; z-index: 10000; font-size: 12px;">
        <div>showProcessModal: {{ $showProcessModal ? 'true' : 'false' }}</div>
        <div>selectedOrder: {{ $selectedOrder ? 'exists' : 'null' }}</div>
        <div>Modal Display: {{ $showProcessModal && $selectedOrder ? 'flex' : 'none' }}</div>
    </div>
        <div class="apple-modal" id="processReturnModalContent">
            <div class="apple-modal-header">
                <h3 class="apple-modal-title" id="processReturnModalTitle">Process Return Request</h3>
                <button type="button" 
                        class="apple-modal-close" 
                        id="processReturnModalClose"
                        wire:click="$set('showProcessModal', false)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
            
            @if($selectedOrder)
            <div class="apple-modal-body">
                <div class="apple-modal-section">
                    <h4 class="apple-section-title">Order Details</h4>
                    <div class="apple-detail-grid">
                        <div class="apple-detail-item">
                            <span class="apple-detail-label">Transaction Code:</span>
                            <span class="apple-detail-value">{{ $selectedOrder->transaction_code }}</span>
                        </div>
                        <div class="apple-detail-item">
                            <span class="apple-detail-label">Customer:</span>
                            <span class="apple-detail-value">{{ $selectedOrder->user->name }}</span>
                        </div>
                        <div class="apple-detail-item">
                            <span class="apple-detail-label">Product:</span>
                            <span class="apple-detail-value">{{ $selectedOrder->product->product_name }}</span>
                        </div>
                        <div class="apple-detail-item">
                            <span class="apple-detail-label">Quantity:</span>
                            <span class="apple-detail-value">{{ $selectedOrder->order_quantity }} PC(s)</span>
                        </div>
                        <div class="apple-detail-item">
                            <span class="apple-detail-label">Total Amount:</span>
                            <span class="apple-detail-value">₱{{ number_format($selectedOrder->order_total_amount, 2) }}</span>
                        </div>
                    </div>
                </div>

                <div class="apple-modal-section">
                    <h4 class="apple-section-title">Return Details</h4>
                    <div class="apple-detail-grid">
                        <div class="apple-detail-item">
                            <span class="apple-detail-label">Requested At:</span>
                            <span class="apple-detail-value">{{ $selectedOrder->return_requested_at->format('M d, Y h:i A') }}</span>
                        </div>
                        <div class="apple-detail-item">
                            <span class="apple-detail-label">Status:</span>
                            <span class="apple-detail-value">{{ $selectedOrder->return_status }}</span>
                        </div>
                    </div>
                    
                    @if($selectedOrder->return_reason)
                    <div class="apple-reason-section">
                        <span class="apple-detail-label">Return Reason:</span>
                        <div class="apple-reason-content">{{ $selectedOrder->return_reason }}</div>
                    </div>
                    @endif

                    @php
                        $returnMedia = $selectedOrder->return_media;
                        if (is_string($returnMedia)) {
                            $returnMedia = json_decode($returnMedia, true) ?? [];
                        }
                        $returnMedia = is_array($returnMedia) ? $returnMedia : [];
                        
                        // Ensure all items in returnMedia are strings
                        $returnMedia = array_filter(array_map(function($item) {
                            return is_string($item) ? $item : (is_array($item) ? json_encode($item) : null);
                        }, $returnMedia));
                    @endphp
                    @if(count($returnMedia) > 0)
                    <div class="apple-media-section">
                        <span class="apple-detail-label">Attached Media:</span>
                        <div class="apple-media-grid">
                            @foreach ($returnMedia as $media)
                                <div class="apple-media-item">
                                    @php
                                        $ext = pathinfo($media, PATHINFO_EXTENSION);
                                    @endphp
                                    @if (in_array(strtolower($ext), ['jpg','jpeg','png','gif']))
                                        <img src="{{ asset('storage/' . $media) }}" class="apple-media-image" />
                                    @elseif (in_array(strtolower($ext), ['mp4','mov','avi','webm']))
                                        <video src="{{ asset('storage/' . $media) }}" controls class="apple-media-video"></video>
                                    @else
                                        <a href="{{ asset('storage/' . $media) }}" target="_blank" class="apple-media-link">View File</a>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                @if($selectedOrder->return_status === 'Pending')
                <div class="apple-modal-section">
                    <label class="apple-form-label">Processing Note</label>
                    <textarea class="apple-form-textarea" 
                              wire:model="processingNote" 
                              rows="4" 
                              placeholder="Enter your processing note here..."
                              required></textarea>
                    @error('processingNote') 
                        <span class="apple-form-error">{{ $message }}</span> 
                    @enderror
                </div>
                @endif
            </div>

            <div class="apple-modal-footer">
                @if($selectedOrder->return_status === 'Pending')
                    <button type="button" class="apple-btn apple-btn-secondary" wire:click="$set('showProcessModal', false)">
                        Cancel
                    </button>
                    <button type="button" class="apple-btn apple-btn-danger" wire:click="rejectReturn">
                        <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="15" y1="9" x2="9" y2="15"/>
                            <line x1="9" y1="9" x2="15" y2="15"/>
                        </svg>
                        Reject Request
                    </button>
                    <button type="button" class="apple-btn apple-btn-success" wire:click="approveReturn">
                        <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Approve Request
                    </button>
                @else
                    <button type="button" class="apple-btn apple-btn-secondary" wire:click="$set('showProcessModal', false)">
                        Close
                    </button>
                @endif
            </div>
            @endif
        </div>
    </div>

    <style>
    /* Apple Design System for Returns */
    .apple-returns-container {
        font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'SF Pro Text', system-ui, sans-serif;
        background: #f5f5f7;
        min-height: 100vh;
        padding: 2rem;
    }

    /* Ensure modal is clickable */
    .apple-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    }

    .apple-modal {
        background: white;
        border-radius: 16px;
        max-width: 600px;
        width: 90%;
        max-height: 80vh;
        overflow-y: auto;
        position: relative;
        z-index: 10000;
    }

    /* Ensure buttons are clickable */
    .apple-btn {
        cursor: pointer !important;
        pointer-events: auto !important;
        position: relative;
        z-index: 1000 !important;
        display: inline-block;
        user-select: none;
    }
    
    .apple-return-actions {
        pointer-events: auto !important;
        z-index: 1000 !important;
        position: relative;
    }
    
    .apple-return-card {
        position: relative;
        z-index: 1;
    }
    
    /* Ensure no parent elements block clicks */
    .apple-returns-container * {
        pointer-events: auto;
    }
    
    .apple-returns-container .apple-return-card {
        overflow: visible !important;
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
        color: #ff9500;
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
        color: #ff9500;
        background: #fff4e6;
        border: 1px solid #ffcc80;
    }

    .apple-status-approved {
        color: #30d158;
        background: #e6ffe6;
        border: 1px solid #c3e6c9;
    }

    .apple-status-rejected {
        color: #ff3b30;
        background: #ffe6e6;
        border: 1px solid #ffb3b3;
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
        background: linear-gradient(135deg, #ff9500, #ffb347);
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
        background: #fff4e6;
        padding: 1rem;
        border-radius: 12px;
        border: 1px solid #ffcc80;
    }

    .apple-reason-label {
        font-size: 0.9rem;
        font-weight: 600;
        color: #ff9500;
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
        transform: translateY(-1px);
    }

    .apple-btn-secondary {
        background: #f2f2f7;
        color: #1d1d1f;
    }

    .apple-btn-secondary:hover {
        background: #e5e5e7;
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
        backdrop-filter: blur(10px);
        z-index: 1000;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }

    .apple-modal {
        background: white;
        border-radius: 20px;
        max-width: 800px;
        width: 100%;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    }

    .apple-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 2rem 2rem 1rem;
        border-bottom: 1px solid #f2f2f7;
    }

    .apple-modal-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1d1d1f;
        margin: 0;
    }

    .apple-modal-close {
        background: none;
        border: none;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
        color: #86868b;
    }

    .apple-modal-close:hover {
        background: #f2f2f7;
        color: #1d1d1f;
    }

    .apple-modal-close svg {
        width: 18px;
        height: 18px;
    }

    .apple-modal-body {
        padding: 2rem;
    }

    .apple-modal-section {
        margin-bottom: 2rem;
    }

    .apple-section-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: #1d1d1f;
        margin-bottom: 1rem;
    }

    .apple-detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1rem;
    }

    .apple-detail-item {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .apple-detail-label {
        font-size: 0.9rem;
        font-weight: 600;
        color: #86868b;
    }

    .apple-detail-value {
        font-size: 1rem;
        color: #1d1d1f;
    }

    .apple-reason-section {
        margin-top: 1rem;
    }

    .apple-reason-content {
        background: #f2f2f7;
        padding: 1rem;
        border-radius: 12px;
        margin-top: 0.5rem;
        line-height: 1.5;
        color: #1d1d1f;
    }

    .apple-media-section {
        margin-top: 1rem;
    }

    .apple-media-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
        gap: 1rem;
        margin-top: 0.5rem;
    }

    .apple-media-item {
        border-radius: 12px;
        overflow: hidden;
    }

    .apple-media-image,
    .apple-media-video {
        width: 100%;
        height: 120px;
        object-fit: cover;
        border-radius: 12px;
    }

    .apple-media-link {
        display: block;
        padding: 1rem;
        background: #f2f2f7;
        border-radius: 12px;
        text-align: center;
        color: #007aff;
        text-decoration: none;
        font-weight: 500;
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

    .apple-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 1rem;
        padding: 1rem 2rem 2rem;
        border-top: 1px solid #f2f2f7;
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

    <script>
        // Enhanced debugging for Livewire
        document.addEventListener('livewire:initialized', () => {
            console.log('=== LIVEWIRE INITIALIZED ===');
            console.log('Livewire version:', Livewire.version);
            console.log('Available components:', Object.keys(Livewire.all()));
            
            // Check if our component exists
            const component = Livewire.find('admin.returns.index');
            console.log('Our component found:', component);
            if (component) {
                console.log('Component methods:', Object.getOwnPropertyNames(component));
                console.log('Component state:', component.get());
            }
        });

        // Test direct call function
        window.testDirectCall = function() {
            console.log('=== TESTING DIRECT CALL ===');
            try {
                const component = Livewire.find('admin.returns.index');
                if (component) {
                    console.log('Component found, calling testProcessReturn...');
                    component.call('testProcessReturn');
                } else {
                    console.error('Component not found');
                    alert('Livewire component not found!');
                }
            } catch (e) {
                console.error('Direct call failed:', e);
                alert('Direct call failed: ' + e.message);
            }
        };

        // Enhanced click debugging
        document.addEventListener('click', function(e) {
            if (e.target.textContent.includes('Process Request')) {
                console.log('=== PROCESS REQUEST BUTTON CLICKED ===');
                console.log('Button element:', e.target);
                console.log('Button text:', e.target.textContent);
                console.log('Button wire:click:', e.target.getAttribute('wire:click'));
                console.log('Button data-order-id:', e.target.getAttribute('data-order-id'));
                console.log('Livewire available:', typeof Livewire !== 'undefined');
                
                // Show alert for immediate feedback
                alert('Process Request button clicked! Check console for details.');
                
                // Try to manually trigger the Livewire method
                const orderId = e.target.getAttribute('data-order-id');
                if (orderId) {
                    console.log('Attempting manual trigger for order ID:', orderId);
                    try {
                        const component = Livewire.find('admin.returns.index');
                        if (component) {
                            console.log('Calling processReturn with ID:', orderId);
                            component.call('processReturn', parseInt(orderId));
                        } else {
                            console.error('Component not found for manual trigger');
                        }
                    } catch (e) {
                        console.error('Manual trigger failed:', e);
                    }
                }
            }
        });

        // Monitor Livewire events
        document.addEventListener('livewire:request', (event) => {
            console.log('=== LIVEWIRE REQUEST ===');
            console.log('Method:', event.detail.method);
            console.log('Component:', event.detail.component);
        });

        document.addEventListener('livewire:response', (event) => {
            console.log('=== LIVEWIRE RESPONSE ===');
            console.log('Status:', event.detail.status);
            console.log('Success:', event.detail.success);
        });

        document.addEventListener('livewire:exception', (event) => {
            console.error('=== LIVEWIRE EXCEPTION ===');
            console.error('Error:', event.detail.message);
        });
    </script>
</div> 