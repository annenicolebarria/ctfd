<div class="apple-job-orders-container">
    <!-- Header Section -->
    <div class="apple-page-header">
        <div class="apple-page-title">
            <h1 style="color: #111;">JOB ORDERS</h1>
            <p class="apple-page-subtitle">Manage production tickets and job orders</p>
        </div>
        <div class="apple-page-stats">
            <div class="apple-stat-card">
                <div class="apple-stat-value">{{ $jobOrders->total() }}</div>
                <div class="apple-stat-label">Total Orders</div>
            </div>
            <div class="apple-stat-card">
                <div class="apple-stat-value">{{ $jobOrders->where('status', 'pending')->count() }}</div>
                <div class="apple-stat-label">Pending</div>
            </div>
            <div class="apple-stat-card">
                <div class="apple-stat-value">{{ $jobOrders->where('status', 'in_progress')->count() }}</div>
                <div class="apple-stat-label">In Progress</div>
            </div>
        </div>
    </div>

    <!-- Actions Section -->
    <div class="apple-actions-section">
        <div class="apple-actions-content">
            <div class="apple-search-container">
                <svg class="apple-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <circle cx="11" cy="11" r="8" />
                    <path d="m21 21-4.35-4.35" />
                </svg>
                <input type="search" class="apple-search-input"
                    placeholder="Search job orders, customers, or products..." wire:model.live.debounce.300ms="search">
            </div>

            <div class="apple-action-buttons">
                <a href="{{ route('admin.production-ticket.create') }}" class="apple-btn apple-btn-primary">
                    <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Create Production Ticket
                </a>
            </div>
        </div>
    </div>

    <!-- Job Orders Grid -->
    <div class="apple-job-orders-grid">
        @forelse($jobOrders as $order)
            <div class="apple-job-order-card" wire:key="job-order-{{ $order->id }}">
                <!-- Job Order Header -->
                <div class="apple-job-order-header">
                    <div class="apple-job-order-id">
                        <span class="apple-job-order-code">{{ $order->order_reference }}</span>
                        <span class="apple-job-order-date">{{ $order->created_at->format('M d, Y h:i A') }}</span>
                    </div>
                    <div class="apple-job-order-status">
                        <span
                            class="apple-status-badge apple-status-{{ strtolower(str_replace(' ', '-', $order->status)) }}">
                            @if($order->status === 'pending')
                                <svg class="apple-status-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            @elseif($order->status === 'in_progress')
                                <svg class="apple-status-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            @elseif($order->status === 'completed')
                                <svg class="apple-status-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            @else
                                <svg class="apple-status-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            @endif
                            {{ strtoupper($order->status) }}
                        </span>
                    </div>
                </div>
                <!-- Customer & Product Info -->
                <div class="apple-job-order-content">
                    <div class="apple-job-order-customer">
                        <div class="apple-customer-avatar">
                            {{ substr($order->customer_name, 0, 1) }}
                        </div>
                        <div class="apple-customer-info">
                            <div class="apple-customer-name">{{ $order->customer_name }}</div>
                            <div class="apple-customer-email">{{ $order->creator->name ?? 'System' }}</div>
                        </div>
                    </div>

                    <div class="apple-job-order-product">
                        <div class="apple-product-name">{{ $order->product }}</div>
                        <div class="apple-product-details">
                            <span class="apple-product-shade">Shade: {{ $order->shade }}</span>
                            <span class="apple-product-items">{{ $order->total_items }} items</span>
                        </div>
                    </div>

                    <div class="apple-job-order-meta">
                        <div class="apple-meta-item">
                            <span class="apple-meta-label">Priority</span>
                            <span class="apple-priority-badge apple-priority-{{ $order->priority }}">
                                {{ ucfirst($order->priority) }}
                            </span>
                        </div>
                        <div class="apple-meta-item">
                            <span class="apple-meta-label">Due Date</span>
                            <span class="apple-meta-value">{{ $order->due_date->format('M d, Y') }}</span>
                        </div>
                        <div class="apple-meta-item">
                            <span class="apple-meta-label">Missing Items</span>
                            @php
                                $missingItems = $order->items->sum('quantity_missing');
                            @endphp
                            @if($missingItems > 0)
                                <span class="apple-missing-badge">{{ $missingItems }} items</span>
                            @else
                                <span class="apple-complete-badge">None</span>
                            @endif
                        </div>
                    </div>
                </div>

                @if($order->fabrication_time || $order->packaging_time || $order->quality_check_time || $order->labeling_time)
                        <div class="apple-job-order-meta" style="margin-top: 1rem;">
                            <div class="apple-meta-item">
                                <span class="apple-meta-label">Fabrication & Mixing (mins)</span>
                                <span class="apple-meta-value">{{ $order->fabrication_time ?? 0 }}</span>
                            </div>
                            <div class="apple-meta-item">
                                <span class="apple-meta-label">Packaging (mins)</span>
                                <span class="apple-meta-value">{{ $order->packaging_time ?? 0 }}</span>
                            </div>
                            <div class="apple-meta-item">
                                <span class="apple-meta-label">Quality Check (mins)</span>
                                <span class="apple-meta-value">{{ $order->quality_check_time ?? 0 }}</span>
                            </div>
                            <div class="apple-meta-item">
                                <span class="apple-meta-label">Labeling (mins)</span>
                                <span class="apple-meta-value">{{ $order->labeling_time ?? 0 }}</span>
                            </div>
                            <div class="apple-meta-item">
                                <span class="apple-meta-label" style="font-weight:700;">Total (mins)</span>
                                <span class="apple-meta-value" style="font-weight:700; color:#007aff;">
                                    {{ $order->total_estimated_time ?? (
                        ($order->fabrication_time ?? 0) +
                        ($order->packaging_time ?? 0) +
                        ($order->quality_check_time ?? 0) +
                        ($order->labeling_time ?? 0)
                    ) }}
                                </span>
                            </div>

                            @if($order->status === 'in_progress' && $order->countdown_ends_at)
                                <div class="apple-meta-item" wire:key="timer-{{ $order->id }}-{{ $order->countdown_ends_at }}"
                                    x-data="countdownTimer('{{ \Carbon\Carbon::parse($order->countdown_ends_at)->toIso8601String() }}')"
                                    x-init="start()" wire:poll.60s="autoCompleteIfDone({{ $order->id }})">


                                    <span class="apple-meta-label" style="font-weight:700;">Time Remaining</span>
                                    <span class="apple-meta-value" x-text="timeLeft" style="padding-left:10px;"
                                        :style="finished ? 'color:#30d158; font-weight:600;' : 'color:#ff9500; font-weight:600;'">
                                    </span>
                                </div>
                            @endif



                        </div>
                @endif


                <style>
                    /* 🧮 Production Time Calculator Modal */
                    .apple-modal h3.apple-modal-title {
                        font-size: 1.4rem;
                        font-weight: 600;
                        color: #111;
                        letter-spacing: -0.02em;
                    }

                    .apple-modal-body {
                        background: #fff;
                        padding: 2rem;
                        border-top: 1px solid #f2f2f7;
                        border-bottom: 1px solid #f2f2f7;
                    }

                    .apple-modal-body label {
                        display: block;
                        font-size: 0.9rem;
                        font-weight: 600;
                        color: #86868b;
                        margin-bottom: 0.5rem;
                        letter-spacing: 0.3px;
                    }

                    .apple-modal-body input.apple-search-input {
                        width: 100%;
                        border: 2px solid #e5e5e7;
                        border-radius: 10px;
                        padding: 0.6rem 0.8rem;
                        font-size: 1rem;
                        color: #111;
                        background-color: #fbfbfd;
                        transition: all 0.2s ease;
                    }

                    .apple-modal-body input.apple-search-input:focus {
                        border-color: #007aff;
                        background: white;
                        box-shadow: 0 0 0 4px rgba(0, 122, 255, 0.1);
                        outline: none;
                    }

                    .apple-modal-body .grid {
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
                        gap: 1.5rem;
                    }

                    .apple-modal-footer {
                        display: flex;
                        justify-content: flex-end;
                        align-items: center;
                        gap: 1rem;
                        padding: 1rem 2rem;
                        background: #f8f9fa;
                        border-top: 1px solid #eaeaea;
                    }

                    /* Buttons */
                    .apple-btn-success {
                        background: #30d158;
                        color: white;
                        font-weight: 600;
                        padding: 0.7rem 1.4rem;
                        border-radius: 10px;
                        border: none;
                        transition: all 0.2s ease;
                    }

                    .apple-btn-success:hover {
                        background: #28b04b;
                        transform: translateY(-1px);
                    }

                    .apple-btn-secondary {
                        background: #e0e0e5;
                        color: #333;
                        font-weight: 600;
                        padding: 0.7rem 1.4rem;
                        border-radius: 10px;
                        border: none;
                        transition: all 0.2s ease;
                    }

                    .apple-btn-secondary:hover {
                        background: #d1d1d6;
                        transform: translateY(-1px);
                    }
                </style>
                <!-- Job Order Actions -->
                <div class="apple-job-order-actions">
                    <button class="apple-btn apple-btn-info" wire:click="openViewModal({{ $order->id }})">
                        <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        View Details
                    </button>

                    @if($order->status === 'pending')
                        {{-- 🔹 Step 1: Start Progress -> Opens Time Calculator --}}
                        <button class="apple-btn apple-btn-warning" wire:click="markAsInProgress({{ $order->id }})"
                            wire:loading.attr="disabled" wire:target="markAsInProgress">
                            <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            <span wire:loading.remove wire:target="markAsInProgress">Start Progress</span>
                            <span wire:loading wire:target="markAsInProgress">Processing...</span>
                        </button>

                    @elseif($order->status === 'in_progress')
                        {{-- 🔹 Step 2: Show dynamic timer and edit option --}}
                        <div class="flex justify-center gap-3 items-center" wire:poll.5s="autoCompleteIfDone({{ $order->id }})">

                            <button class="apple-btn apple-btn-primary" wire:click="openTimeCalculator({{ $order->id }})">
                                <i class="fas fa-clock"></i> Edit Timer
                            </button>

                            <span x-data="countdownTimer('{{ optional($order->countdown_ends_at)->toIso8601String() }}')"
                                x-init="start()" x-text="finished ? 'Completed' : 'Processing... Please wait...'"
                                style="padding-left: 12px; color:#555; font-weight:500;"
                                :style="finished ? 'padding-left:12px; color:#30d158; font-weight:600;' : 'padding-left:12px; color:#555; font-weight:500;'">
                            </span>
                        </div>

                    @endif


                </div>

            </div>
        @empty
            <div class="apple-empty-state">
                <div class="apple-empty-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <h3 class="apple-empty-title">No job orders found</h3>
                <p class="apple-empty-description">There are no job orders matching your current filters.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($jobOrders->hasPages())
        <div class="apple-pagination-container">
            {{ $jobOrders->links() }}
        </div>
    @endif

    <!-- View Modal -->
    @if($showViewModal)
        <div class="apple-modal-overlay" wire:ignore.self>
            <div class="apple-modal apple-modal-large">
                <div class="apple-modal-header">
                    <h3 class="apple-modal-title">Job Order Details</h3>
                    <button type="button" class="apple-modal-close" wire:click="closeViewModal">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="apple-modal-body">
                    @if($selectedJobOrder)
                        <!-- Basic Information -->
                        <div class="apple-modal-section">
                            <h4 class="apple-section-title">Basic Information</h4>
                            <div class="apple-details-grid">
                                <div class="apple-detail-item">
                                    <span class="apple-detail-label">Reference</span>
                                    <span class="apple-detail-value">{{ $selectedJobOrder->order_reference }}</span>
                                </div>
                                <div class="apple-detail-item">
                                    <span class="apple-detail-label">Customer</span>
                                    <span class="apple-detail-value">{{ $selectedJobOrder->customer_name }}</span>
                                </div>
                                <div class="apple-detail-item">
                                    <span class="apple-detail-label">Status</span>
                                    <span
                                        class="apple-status-badge apple-status-{{ strtolower(str_replace(' ', '-', $selectedJobOrder->status)) }}">
                                        {{ ucfirst($selectedJobOrder->status) }}
                                    </span>
                                </div>
                                <div class="apple-detail-item">
                                    <span class="apple-detail-label">Priority</span>
                                    <span class="apple-priority-badge apple-priority-{{ $selectedJobOrder->priority }}">
                                        {{ ucfirst($selectedJobOrder->priority) }}
                                    </span>
                                </div>
                                <div class="apple-detail-item">
                                    <span class="apple-detail-label">Due Date</span>
                                    <span class="apple-detail-value">{{ $selectedJobOrder->due_date->format('M d, Y') }}</span>
                                </div>
                                <div class="apple-detail-item">
                                    <span class="apple-detail-label">Created By</span>
                                    <span class="apple-detail-value">{{ $selectedJobOrder->creator->name ?? 'System' }}</span>
                                </div>
                            </div>
                        </div>
                        @if($selectedJobOrder->fabrication_time || $selectedJobOrder->packaging_time || $selectedJobOrder->quality_check_time || $selectedJobOrder->labeling_time)
                                <div class="apple-modal-section">
                                    <h4 class="apple-section-title">Production Time</h4>
                                    <div class="apple-details-grid">
                                        <div class="apple-detail-item">
                                            <span class="apple-detail-label">Fabrication & Mixing (mins)</span>
                                            <span class="apple-detail-value">{{ $selectedJobOrder->fabrication_time ?? 0 }}</span>
                                        </div>
                                        <div class="apple-detail-item">
                                            <span class="apple-detail-label">Packaging (mins)</span>
                                            <span class="apple-detail-value">{{ $selectedJobOrder->packaging_time ?? 0 }}</span>
                                        </div>
                                        <div class="apple-detail-item">
                                            <span class="apple-detail-label">Quality Check (mins)</span>
                                            <span class="apple-detail-value">{{ $selectedJobOrder->quality_check_time ?? 0 }}</span>
                                        </div>
                                        <div class="apple-detail-item">
                                            <span class="apple-detail-label">Labeling (mins)</span>
                                            <span class="apple-detail-value">{{ $selectedJobOrder->labeling_time ?? 0 }}</span>
                                        </div>
                                        <div class="apple-detail-item" style="grid-column: 1 / -1;">
                                            <span class="apple-detail-label" style="font-weight:700;">Total (mins)</span>
                                            <span class="apple-detail-value" style="font-weight:700; color:#007aff;">
                                                {{ $selectedJobOrder->total_estimated_time ?? (
                                ($selectedJobOrder->fabrication_time ?? 0) +
                                ($selectedJobOrder->packaging_time ?? 0) +
                                ($selectedJobOrder->quality_check_time ?? 0) +
                                ($selectedJobOrder->labeling_time ?? 0)
                            ) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                        @endif
                        <style>
                            .apple-detail-value[style*="color:#007aff"] {
                                font-size: 1.1rem;
                                letter-spacing: 0.3px;
                            }
                        </style>
                        <!-- Production Details -->
                        <div class="apple-modal-section">
                            <h4 class="apple-section-title">Production Details</h4>
                            <div class="apple-details-grid">
                                <div class="apple-detail-item">
                                    <span class="apple-detail-label">Product</span>
                                    <span class="apple-detail-value">{{ $selectedJobOrder->product }}</span>
                                </div>
                                <div class="apple-detail-item">
                                    <span class="apple-detail-label">Shade</span>
                                    <span class="apple-detail-value">{{ $selectedJobOrder->shade }}</span>
                                </div>
                                <div class="apple-detail-item">
                                    <span class="apple-detail-label">Issued By</span>
                                    <span class="apple-detail-value">{{ $selectedJobOrder->issued_by }}</span>
                                </div>
                                <div class="apple-detail-item">
                                    <span class="apple-detail-label">Date Issued</span>
                                    <span class="apple-detail-value">{{ $selectedJobOrder->date_issued }}</span>
                                </div>
                                <div class="apple-detail-item">
                                    <span class="apple-detail-label">PO Box No</span>
                                    <span class="apple-detail-value">{{ $selectedJobOrder->po_box_no }}</span>
                                </div>
                                <div class="apple-detail-item">
                                    <span class="apple-detail-label">SW ON</span>
                                    <span class="apple-detail-value">{{ $selectedJobOrder->sw_on }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Technical Details -->
                        <div class="apple-modal-section">
                            <h4 class="apple-section-title">Technical Details</h4>
                            <div class="apple-details-grid">
                                <div class="apple-detail-item">
                                    <span class="apple-detail-label">Dentin CN</span>
                                    <span class="apple-detail-value">{{ $selectedJobOrder->dentin_cn }}</span>
                                </div>
                                <div class="apple-detail-item">
                                    <span class="apple-detail-label">HALS CN</span>
                                    <span class="apple-detail-value">{{ $selectedJobOrder->hals_cn }}</span>
                                </div>
                                <div class="apple-detail-item">
                                    <span class="apple-detail-label">SCHN CN</span>
                                    <span class="apple-detail-value">{{ $selectedJobOrder->schn_cn }}</span>
                                </div>
                                <div class="apple-detail-item">
                                    <span class="apple-detail-label">Annealing Date</span>
                                    <span class="apple-detail-value">{{ $selectedJobOrder->annealing_date }}</span>
                                </div>
                                <div class="apple-detail-item">
                                    <span class="apple-detail-label">Annealing Time</span>
                                    <span class="apple-detail-value">{{ $selectedJobOrder->annealing_time }}</span>
                                </div>
                                @if($selectedJobOrder->remarks)
                                    <div class="apple-detail-item" style="grid-column: 1 / -1;">
                                        <span class="apple-detail-label">Remarks</span>
                                        <span class="apple-detail-value">{{ $selectedJobOrder->remarks }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        @if($selectedJobOrder->items->count() > 0)
                            <!-- Items Section -->
                            <div class="apple-modal-section">
                                <h4 class="apple-section-title">Items</h4>
                                <div class="apple-items-table">
                                    <div class="apple-table-header">
                                        <div class="apple-table-cell">Product</div>
                                        <div class="apple-table-cell">Required</div>
                                        <div class="apple-table-cell">In Stock</div>
                                        <div class="apple-table-cell">Missing</div>
                                        <div class="apple-table-cell">Status</div>
                                    </div>
                                    @foreach($selectedJobOrder->items as $item)
                                        <div class="apple-table-row">
                                            <div class="apple-table-cell">
                                                <span class="apple-item-name">{{ $item->product->product_name ?? 'N/A' }}</span>
                                            </div>
                                            <div class="apple-table-cell">
                                                <span class="apple-item-quantity">{{ $item->quantity_required }}</span>
                                            </div>
                                            <div class="apple-table-cell">
                                                <span class="apple-item-quantity">{{ $item->quantity_in_stock }}</span>
                                            </div>
                                            <div class="apple-table-cell">
                                                @if($item->quantity_missing > 0)
                                                    <span class="apple-missing-badge">{{ $item->quantity_missing }}</span>
                                                @else
                                                    <span class="apple-complete-badge">0</span>
                                                @endif
                                            </div>
                                            <div class="apple-table-cell">
                                                <span
                                                    class="apple-status-badge apple-status-{{ strtolower(str_replace(' ', '-', $item->status)) }}">
                                                    {{ ucfirst($item->status) }}
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endif
                </div>
                <div class="apple-modal-footer">
                    <button type="button" class="apple-btn apple-btn-secondary" wire:click="closeViewModal">
                        <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        Close
                    </button>
                </div>

            </div>
        </div>

    @endif
    @if($showTimeCalculator)
        <div class="apple-modal-overlay">
            <div class="apple-modal">
                <div class="apple-modal-header">
                    <h3 class="apple-modal-title">PRODUCTION TIME CALCULATOR</h3>
                    <button type="button" class="apple-modal-close" wire:click="$set('showTimeCalculator', false)">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="apple-modal-body">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="apple-detail-label">Fabrication & Mixing (mins)</label>
                            <input type="number" class="apple-search-input" wire:model.defer="fabrication_time">
                        </div>

                        <div>
                            <label class="apple-detail-label">Packaging (mins)</label>
                            <input type="number" class="apple-search-input" wire:model.defer="packaging_time">
                        </div>

                        <div>
                            <label class="apple-detail-label">Quality Check (mins)</label>
                            <input type="number" class="apple-search-input" wire:model.defer="quality_check_time">
                        </div>

                        <div>
                            <label class="apple-detail-label">Labeling (mins)</label>
                            <input type="number" class="apple-search-input" wire:model.defer="labeling_time">
                        </div>
                    </div>
                </div>

                <div class="apple-modal-footer">
                    <button class="apple-btn apple-btn-success" wire:click="saveTimeEstimates">
                        Save
                    </button>
                    <button class="apple-btn apple-btn-secondary" wire:click="$set('showTimeCalculator', false)">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    @endif
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('alert', (payload) => {
                console.log('ALERT RECEIVED:', payload); // Debug line - can remove later

                // ✅ Support Livewire v3 payload format (object OR array)
                const data = Array.isArray(payload) ? payload[0] : payload;

                Swal.fire({
                    title: data.title ?? 'Notification',
                    text: data.message ?? '',
                    icon: data.type ?? 'info',
                    confirmButtonText: 'Got it!',
                    confirmButtonColor: '#007aff',
                    background: '#ffffff',
                    color: '#111',
                    timer: 2500,
                    timerProgressBar: true,
                    showConfirmButton: true,
                    showClass: { popup: 'animate__animated animate__fadeInDown' },
                    hideClass: { popup: 'animate__animated animate__fadeOutUp' }
                });
            });
        });
    </script>



    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('countdownTimer', (iso) => ({
                endsAt: iso ? new Date(iso).getTime() : null,
                timeLeft: 'Calculating...',
                finished: false,
                timer: null,

                fmt(n) {
                    return n.toString().padStart(2, '0');
                },

                updateTime() {
                    if (!this.endsAt) {
                        this.timeLeft = 'No timer set';
                        return;
                    }

                    const now = Date.now();
                    const diff = this.endsAt - now;

                    if (diff <= 0) {
                        this.timeLeft = 'Completed';
                        this.finished = true;
                        clearInterval(this.timer);
                        return;
                    }

                    const hrs = Math.floor(diff / 3600000);
                    const mins = Math.floor((diff % 3600000) / 60000);
                    const secs = Math.floor((diff % 60000) / 1000);

                    this.timeLeft = `${this.fmt(hrs)}h ${this.fmt(mins)}m ${this.fmt(secs)}s remaining`;
                },

                start() {
                    this.updateTime();
                    this.timer = setInterval(() => this.updateTime(), 1000);
                }
            }));

            // 🧠 Global store (backup if Alpine reinitializes)
            Alpine.store('timers', {
                reinitAll() {
                    document.querySelectorAll('[x-data*="countdownTimer"]').forEach(el => {
                        if (el.__x) return;
                        Alpine.initTree(el);
                    });
                }
            });
        });
    </script>
    <script>
        document.addEventListener('livewire:load', () => {
            // Reinitialize Alpine countdown timers after Livewire updates
            Livewire.hook('morph.updated', () => {
                if (window.Alpine && Alpine.store('timers')) {
                    Alpine.store('timers').reinitAll();
                }
            });
        });

        // Optional: reinit when Livewire navigates or custom event fires
        document.addEventListener('livewire:navigated', () => {
            if (window.Alpine && Alpine.store('timers')) {
                Alpine.store('timers').reinitAll();
            }
        });

        document.addEventListener('refresh-countdown', () => {
            if (window.Alpine && Alpine.store('timers')) {
                Alpine.store('timers').reinitAll();
            }
        });
    </script>


    <style>
        /* Apple Design System for Job Orders */
        .apple-job-orders-container {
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
            color: #007aff;
            margin-bottom: 0.25rem;
        }

        .apple-stat-label {
            font-size: 0.9rem;
            color: #86868b;
            font-weight: 500;
        }

        /* Actions Section */
        .apple-actions-section {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.04);
        }

        .apple-actions-content {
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

        .apple-action-buttons {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        /* Job Orders Grid */
        .apple-job-orders-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .apple-job-order-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.04);
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            position: relative;
            overflow: hidden;
        }

        .apple-job-order-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        .apple-job-order-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f2f2f7;
        }

        .apple-job-order-code {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1d1d1f;
            display: block;
        }

        .apple-job-order-date {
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

        .apple-status-in-progress {
            color: #007aff;
            background: #e3f2fd;
            border: 1px solid #bbdefb;
        }

        .apple-status-completed {
            color: #30d158;
            background: #e6ffe6;
            border: 1px solid #c3e6c9;
        }

        .apple-status-cancelled {
            color: #ff3b30;
            background: #ffebee;
            border: 1px solid #ffcdd2;
        }

        .apple-status-icon {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        .apple-job-order-content {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .apple-job-order-customer {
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

        .apple-job-order-product {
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

        .apple-product-shade {
            font-size: 0.9rem;
            color: #86868b;
        }

        .apple-product-items {
            font-size: 1rem;
            font-weight: 600;
            color: #007aff;
        }

        .apple-job-order-meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 1rem;
        }

        .apple-meta-item {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .apple-meta-label {
            font-size: 0.8rem;
            color: #86868b;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .apple-meta-value {
            font-size: 0.9rem;
            color: #1d1d1f;
            font-weight: 500;
        }

        .apple-priority-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .apple-priority-urgent {
            color: #ff3b30;
            background: #ffebee;
            border: 1px solid #ffcdd2;
        }

        .apple-priority-high {
            color: #ff9500;
            background: #fff3e0;
            border: 1px solid #ffcc02;
        }

        .apple-priority-medium {
            color: #007aff;
            background: #e3f2fd;
            border: 1px solid #bbdefb;
        }

        .apple-priority-low {
            color: #30d158;
            background: #e6ffe6;
            border: 1px solid #c3e6c9;
        }

        .apple-missing-badge {
            color: #ff3b30;
            background: #ffebee;
            border: 1px solid #ffcdd2;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .apple-complete-badge {
            color: #30d158;
            background: #e6ffe6;
            border: 1px solid #c3e6c9;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .apple-job-order-actions {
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
            color: white !important;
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

        .apple-btn-warning {
            background: #007aff;
            color: white;
        }

        .apple-btn-warning:hover {
            background: #0056cc;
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

        .apple-modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            display: flex;
            justify-content: center;
            align-items: flex-start;
            overflow-y: auto;
            z-index: 1000;
            padding: 4rem 1rem;
            /* Adds top spacing */
        }

        /* Make sure modal stays centered with margin for scroll */
        .apple-modal {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
            max-width: 800px;
            width: 100%;
            margin: auto;
            margin-top: 3rem;
            /* 👈 push modal down */
            margin-bottom: 3rem;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            animation: appleModalPop 0.25s ease-out;
        }

        /* Optional: smooth pop-in animation */
        @keyframes appleModalPop {
            0% {
                opacity: 0;
                transform: translateY(-20px) scale(0.97);
            }

            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }


        .apple-modal-large {
            max-width: 800px;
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

        /* Items Table */
        .apple-items-table {
            background: #f8f9fa;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e9ecef;
        }

        .apple-table-header {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr 1fr;
            background: #e9ecef;
            font-weight: 600;
            font-size: 0.9rem;
            color: #495057;
        }

        .apple-table-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr 1fr;
            border-bottom: 1px solid #e9ecef;
            transition: background-color 0.2s ease;
        }

        .apple-table-row:hover {
            background: #f8f9fa;
        }

        .apple-table-row:last-child {
            border-bottom: none;
        }

        .apple-table-cell {
            padding: 1rem;
            display: flex;
            align-items: center;
        }

        .apple-item-name {
            font-weight: 500;
            color: #1d1d1f;
        }

        .apple-item-quantity {
            font-weight: 600;
            color: #007aff;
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
            .apple-job-orders-container {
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

            .apple-actions-content {
                flex-direction: column;
                align-items: stretch;
            }

            .apple-search-container {
                min-width: auto;
            }

            .apple-job-orders-grid {
                grid-template-columns: 1fr;
            }

            .apple-job-order-actions {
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

            .apple-table-header,
            .apple-table-row {
                grid-template-columns: 1fr;
                gap: 0.5rem;
            }

            .apple-table-cell {
                padding: 0.5rem;
                border-bottom: 1px solid #e9ecef;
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

            .apple-job-order-card {
                padding: 1rem;
            }
        }
    </style>
</div>