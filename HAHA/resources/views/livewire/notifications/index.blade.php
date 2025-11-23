<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header Section -->
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title">
                            <i class="fas fa-bell mr-2"></i>
                            All Notifications
                        </h3>
                        <div class="card-tools">
                            <button wire:click="markAllAsRead" class="btn btn-sm btn-primary">
                                <i class="fas fa-check-double mr-1"></i>
                                Mark All Read
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Filters Section -->
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="search">Search Notifications</label>
                               <input type="text" 
       wire:model.live.debounce.300ms="search" 
       class="form-control" 
       placeholder="Search by title, message, or order code...">

<select wire:model.live="filterType" class="form-select">
    <option value="all">All Types</option>
    <option value="order_update">Order Updates</option>
    <option value="job_order_update">Job Order Updates</option>
    <option value="return_request">Return Requests</option>
    <option value="sales_activity">Sales Activities</option>
    <option value="cancelled_order">Cancelled Orders</option>
    <option value="feedback">Feedback / Testimonials</option>
</select>


<select wire:model.live="filterStatus" class="form-select">
    <option value="all">All Status</option>
    <option value="unread">Unread</option>
    <option value="read">Read</option>
</select>


<select wire:model.live="perPage" class="form-control">
    <option value="10">10</option>
    <option value="15">15</option>
    <option value="25">25</option>
    <option value="50">50</option>
</select>

    </div>
</div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="perPage">Per Page</label>
                                <select wire:model.live="perPage" class="form-control">
                                    <option value="10">10</option>
                                    <option value="15">15</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Notifications List -->
                    <div class="notifications-list">
                        @if($notifications->count() > 0)
                            <div class="notifications-container">
                                @foreach($notifications as $notification)
                                    <div class="notification-item {{ isset($notification['is_read']) && $notification['is_read'] ? 'read' : 'unread' }}">
                                        <div class="notification-card">
                                            <!-- Header Section -->
                                           <div class="notification-header">
    <div class="notification-header-left">
        <div class="notification-icon me-2">
            @switch($notification['type'] ?? 'default')
                @case('order_update')
                    <i class="fas fa-shopping-cart text-primary"></i>
                    @break
                @case('job_order_update')
                    <i class="fas fa-cogs text-info"></i>
                    @break
                @case('return_request')
                    <i class="fas fa-undo text-warning"></i>
                    @break
                @case('sales_activity')
                    <i class="fas fa-chart-line text-success"></i>
                    @break
                @case('product')
                    <i class="fas fa-box-open text-purple"></i>
                    @break
                @case('category')
                    <i class="fas fa-tags text-indigo"></i>
                    @break
                @case('raw_material')
                    <i class="fas fa-cubes text-brown"></i>
                    @break
                @case('supplier')
                    <i class="fas fa-truck text-teal"></i>
                    @break
                @case('purchase_order')
                    <i class="fas fa-file-invoice-dollar text-orange"></i>
                    @break
                @case('out_of_stock')
                    <i class="fas fa-exclamation-triangle text-danger"></i>
                    @break
                @default
                    <i class="fas fa-bell text-secondary"></i>
            @endswitch
        </div>

        <h5 class="notification-title mb-0">
            {{ $notification['title'] ?? 'No Title' }}
        </h5>
    </div>

    <div class="notification-status">
        @if(isset($notification['is_read']) && !$notification['is_read'])
            <span class="badge badge-danger">New</span>
        @else
            <span class="badge badge-success">Read</span>
        @endif
    </div>
</div>
<style>
    .notification-icon i {
    font-size: 1.2rem;
}

.text-purple { color: #6f42c1 !important; }
.text-indigo { color: #6610f2 !important; }
.text-brown { color: #8B4513 !important; }
.text-teal { color: #20c997 !important; }
.text-orange { color: #fd7e14 !important; }

.notification-header-left {
    display: flex;
    align-items: center;
    gap: 8px;
}
</style>

                                            <!-- Content Section -->
                                            <div class="notification-content">
                                                <p class="notification-message">
                                                    {{ $notification['message'] ?? 'No Message' }}
                                                </p>
                                                
                                                <!-- Organized Details List -->
                                                <div class="notification-details-organized">
                                                    <!-- Time, Read Status, and Order Code on same line -->
                                                    <div class="detail-line detail-meta">
                                                        <span class="detail-text">{{ isset($notification['created_at']) ? $notification['created_at']->diffForHumans() : 'Unknown time' }}</span>
                                                        @if(isset($notification['read_at']) && $notification['read_at'])
                                                            <span class="detail-separator">|</span>
                                                            <span class="detail-text">Read {{ $notification['read_at']->diffForHumans() }}</span>
                                                        @endif
                                                        @if(isset($notification['order_code']) && $notification['order_code'])
                                                            <span class="detail-text detail-code">#{{ $notification['order_code'] }}</span>
                                                        @elseif(isset($notification['job_order_reference']) && $notification['job_order_reference'])
                                                            <span class="detail-text detail-code">#{{ $notification['job_order_reference'] }}</span>
                                                        @endif
                                                    </div>
                                                    
                                                    <!-- Customer name -->
                                                    @if(isset($notification['customer_name']) && $notification['customer_name'])
                                                        <div class="detail-line">
                                                            <span class="detail-text">{{ $notification['customer_name'] }}</span>
                                                        </div>
                                                    @endif
                                                    
                                                    <!-- Product name -->
                                                    @if(isset($notification['product_name']) && $notification['product_name'])
                                                        <div class="detail-line">
                                                            <span class="detail-text">{{ $notification['product_name'] }}</span>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                            <!-- Actions Section -->
                                            <div class="notification-actions">
                                                @if(isset($notification['admin_url']))
                                                    <a href="{{ $notification['admin_url'] }}" class="btn btn-primary">
                                                        <i class="fas fa-external-link-alt"></i>
                                                        View Details
                                                    </a>
                                                @endif
                                                @if(isset($notification['is_read']) && !$notification['is_read'])
                                                    <button wire:click="markAsRead({{ $notification['id'] ?? 0 }}, '{{ $notification['type'] ?? 'unknown' }}')" 
                                                            class="btn btn-success">
                                                        <i class="fas fa-check"></i>
                                                        Mark Read
                                                    </button>
                                                @endif
                                                <button wire:click="deleteNotification({{ $notification['id'] ?? 0 }}, '{{ $notification['type'] ?? 'unknown' }}')" 
                                                        class="btn btn-danger"
                                                        onclick="return confirm('Are you sure you want to delete this notification?')">
                                                    <i class="fas fa-trash"></i>
                                                    Delete
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Pagination -->
                            <div class="d-flex justify-content-center mt-4">
                                {{ $notifications->links() }}
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No notifications found</h5>
                                <p class="text-muted">You don't have any notifications matching your current filters.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
/* Clean Notifications Container */
.notifications-container {
    display: flex;
    flex-direction: column;
    gap: 15px;
    padding: 20px 0;
}

/* Notification Item */
.notification-item {
    width: 100%;
}

.notification-item.unread {
    border-left: 4px solid #007bff;
}

.notification-item.read {
    opacity: 0.9;
}

/* Notification Card */
.notification-card {
    background: #ffffff;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

/* Header Section */
.notification-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 20px;
    background: #f8f9fa;
    border-bottom: 1px solid #e9ecef;
    min-height: 60px;
}

.notification-header-left {
    display: flex;
    align-items: center;
    flex: 1;
    height: 100%;
}

.notification-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #ffffff;
    background: #007bff;
    padding: 8px 12px;
    border-radius: 4px;
    margin: 0;
    display: inline-flex;
    align-items: center;
    white-space: nowrap;
    line-height: 1;
    height: 40px;
    vertical-align: middle;
}

.notification-status .badge {
    font-size: 0.7rem;
    padding: 4px 8px;
    border-radius: 12px;
    font-weight: 600;
}

/* Content Section */
.notification-content {
    padding: 20px;
}

.notification-message {
    color: #495057;
    line-height: 1.5;
    margin-bottom: 15px;
    font-size: 0.95rem;
}

/* Organized Details List */
.notification-details-organized {
    margin-top: 20px;
    padding: 0;
}

.detail-line {
    padding: 6px 0;
    border-bottom: 1px solid #f0f0f0;
}

.detail-line:last-child {
    border-bottom: none;
}

.detail-meta {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.detail-text {
    font-size: 0.9rem;
    color: #495057;
    font-weight: 500;
}

.detail-separator {
    color: #6c757d;
    font-weight: 400;
    margin: 0 4px;
}

.detail-code {
    color: #007bff;
    font-weight: 600;
}

/* Actions Section */
.notification-actions {
    display: flex;
    gap: 8px;
    padding: 15px 20px;
    background: #f8f9fa;
    border-top: 1px solid #e9ecef;
    flex-wrap: wrap;
}

.notification-actions .btn {
    flex: 1;
    min-width: 100px;
    font-size: 0.8rem;
    font-weight: 600;
    padding: 6px 12px;
    border-radius: 4px;
    color: #ffffff !important;
    border: none;
}

.notification-actions .btn-primary {
    background-color: #007bff;
}

.notification-actions .btn-success {
    background-color: #28a745;
}

.notification-actions .btn-danger {
    background-color: #dc3545;
}

.notification-actions .btn:hover {
    opacity: 0.9;
}

/* Responsive Design */
@media (max-width: 768px) {
    .notifications-container {
        gap: 10px;
        padding: 15px 0;
    }
    
    .notification-header {
        padding: 12px 15px;
    }
    
    .notification-header-left {
        height: 100%;
    }
    
    .notification-title {
        font-size: 1rem;
        padding: 6px 10px;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        height: 35px;
        vertical-align: middle;
    }
    
    .notification-content {
        padding: 15px;
    }
    
    .notification-details-organized {
        margin-top: 15px;
    }
    
    .detail-line {
        padding: 5px 0;
    }
    
    .detail-meta {
        gap: 6px;
    }
    
    .detail-text {
        font-size: 0.85rem;
    }
    
    .detail-separator {
        margin: 0 2px;
    }
    
    .notification-actions {
        padding: 12px 15px;
        flex-direction: column;
    }
    
    .notification-actions .btn {
        width: 100%;
        margin-bottom: 5px;
    }
    
    .notification-actions .btn:last-child {
        margin-bottom: 0;
    }
}

@media (max-width: 480px) {
    .notification-header {
        padding: 10px 12px;
    }
    
    .notification-header-left {
        height: 100%;
    }
    
    .notification-title {
        font-size: 0.9rem;
        padding: 5px 8px;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        height: 30px;
        vertical-align: middle;
    }
    
    .notification-content {
        padding: 12px;
    }
    
    .notification-details-organized {
        margin-top: 12px;
    }
    
    .detail-line {
        padding: 4px 0;
    }
    
    .detail-meta {
        gap: 4px;
        flex-wrap: wrap;
    }
    
    .detail-text {
        font-size: 0.8rem;
    }
    
    .detail-separator {
        margin: 0 2px;
    }
    
    .notification-actions {
        padding: 10px 12px;
    }
    
    .notification-message {
        font-size: 0.9rem;
    }
}

/* Empty state styling */
.notifications-list .text-center {
    padding: 60px 20px;
}

.notifications-list .text-center i {
    color: #6c757d;
    margin-bottom: 20px;
}

.notifications-list .text-center h5 {
    color: #495057;
    margin-bottom: 10px;
}

.notifications-list .text-center p {
    color: #6c757d;
    font-size: 1rem;
}
</style>
@endpush
