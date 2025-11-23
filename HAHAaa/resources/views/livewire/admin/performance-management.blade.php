<div class="apple-performance-container">
    <!-- Header Section -->
    <div class="apple-page-header">
        <div class="apple-page-title">
            <h1 style="color: #111;">PERFORMANCE MANAGEMENT</h1>
            <p class="apple-page-subtitle">Comprehensive performance tracking and reporting for all departments</p>
        </div>
        <div class="apple-page-stats">
    @if ($activeTab === 'overview')
        <div class="apple-stat-card">
    <div class="apple-stat-value">
        {{ number_format($activeTab === 'tracker' ? ($trackerStats['total_orders'] ?? 0) : ($overviewStats['orders']['total_orders'] ?? 0)) }}
    </div>
    <div class="apple-stat-label">Total Orders</div>
</div>
<div class="apple-stat-card">
    <div class="apple-stat-value">
        ₱{{ number_format($activeTab === 'tracker' ? ($trackerStats['total_revenue'] ?? 0) : ($overviewStats['orders']['total_revenue'] ?? 0), 2) }}
    </div>
    <div class="apple-stat-label">Total Revenue</div>
</div>
<div class="apple-stat-card">
    <div class="apple-stat-value">
        {{ number_format($activeTab === 'tracker' ? ($trackerStats['total_job_orders'] ?? 0) : ($overviewStats['job_orders']['total_job_orders'] ?? 0)) }}
    </div>
    <div class="apple-stat-label">Job Orders</div>
</div>


    @elseif ($activeTab === 'tracker')
        <div class="apple-stat-card">
            <div class="apple-stat-value">{{ $data->total() ?? 0 }}</div>
            <div class="apple-stat-label">
                {{ $filterType === 'orders' ? 'Orders Tracked' : 'Job Orders Tracked' }}
            </div>
        </div>
        <div class="apple-stat-card">
            <div class="apple-stat-value">
               ₱{{ number_format($filterType === 'orders'
    ? \App\Models\Order::whereBetween('created_at', [
        \Carbon\Carbon::parse($dateFrom)->startOfDay(),
        \Carbon\Carbon::parse($dateTo)->endOfDay()
    ])->whereNotIn('order_status', ['Cancelled'])->sum('order_total_amount')
    : 0, 2) }}

            </div>
            <div class="apple-stat-label">Total Revenue</div>
        </div>
        <div class="apple-stat-card">
            <div class="apple-stat-value">{{ count($userStats) }}</div>
            <div class="apple-stat-label">Active Users</div>
        </div>

    @elseif ($activeTab === 'report')
        <div class="apple-stat-card">
            <div class="apple-stat-value">{{ $orderStats['total_orders'] ?? 0 }}</div>
            <div class="apple-stat-label">Total Orders</div>
        </div>
        <div class="apple-stat-card">
            <div class="apple-stat-value">₱{{ number_format($orderStats['total_revenue'] ?? 0, 0) }}</div>
            <div class="apple-stat-label">Total Revenue</div>
        </div>
        <div class="apple-stat-card">
            <div class="apple-stat-value">{{ $jobOrderStats['total_job_orders'] ?? 0 }}</div>
            <div class="apple-stat-label">Job Orders</div>
        </div>

    @elseif ($activeTab === 'notifications')
        <div class="apple-stat-card">
            <div class="apple-stat-value">{{ $notificationStats['total_notifications'] ?? 0 }}</div>
            <div class="apple-stat-label">Total Notifications</div>
        </div>
        <div class="apple-stat-card">
            <div class="apple-stat-value">{{ $notificationStats['unread_notifications'] ?? 0 }}</div>
            <div class="apple-stat-label">Unread</div>
        </div>
        <div class="apple-stat-card">
            <div class="apple-stat-value">{{ $notificationStats['completion_alerts'] ?? 0 }}</div>
            <div class="apple-stat-label">Completion Alerts</div>
        </div>
    @endif
</div>

    </div>

    <!-- Actions Section -->
    <div class="apple-actions-section">
        <div class="apple-actions-content">
            <div class="apple-action-buttons">
                <button class="apple-btn apple-btn-primary" wire:click="exportPdf">
                    <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Export PDF
                </button>
                <button class="apple-btn apple-btn-success" wire:click="exportExcel">
                    <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Export Excel
                </button>
                <button class="apple-btn apple-btn-secondary" wire:click="refresh" wire:loading.attr="disabled">
                    <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" wire:loading.remove wire:target="refresh">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    <span wire:loading.remove wire:target="refresh">Refresh</span>
                    <span wire:loading wire:target="refresh">Refreshing...</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Management Tabs -->
    <div class="apple-tabs-container">
        <div class="apple-tabs">
            <button class="apple-tab {{ $activeTab === 'overview' ? 'active' : '' }}" 
                    wire:click="setActiveTab('overview')" 
                    type="button">
                <svg class="apple-tab-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Overview
            </button>
            <button class="apple-tab {{ $activeTab === 'tracker' ? 'active' : '' }}" 
                    wire:click="setActiveTab('tracker')" 
                    type="button">
                <svg class="apple-tab-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Performance Tracker
            </button>
            <button class="apple-tab {{ $activeTab === 'report' ? 'active' : '' }}" 
                    wire:click="setActiveTab('report')" 
                    type="button">
                <svg class="apple-tab-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Detailed Reports
            </button>
            <button class="apple-tab {{ $activeTab === 'production' ? 'active' : '' }}" 
        wire:click="setActiveTab('production')" 
        type="button">
    <svg class="apple-tab-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M4 4h16v16H4zM8 8h8v8H8z"/>
    </svg>
    Production Summary
</button>

            <button class="apple-tab {{ $activeTab === 'notifications' ? 'active' : '' }}" 
                    wire:click="setActiveTab('notifications')" 
                    type="button">
                <svg class="apple-tab-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM4.828 7l2.586 2.586a2 2 0 002.828 0L12.828 7H4.828zM4.828 17l2.586-2.586a2 2 0 012.828 0L12.828 17H4.828z"/>
                </svg>
                Order Notifications
                @if ($unreadNotificationsCount > 0)
                    <span class="apple-badge apple-badge-danger">{{ $unreadNotificationsCount }}</span>
                @endif
            </button>
        </div>
    </div>

    <!-- Tab Content -->
    <div class="apple-tab-content">
        @if($activeTab === 'overview')
            <!-- Overview Tab -->
            <div class="apple-overview-grid">
                <div class="apple-stat-card">
                    <div class="apple-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                    <div class="apple-stat-content">
                        <div class="apple-stat-value">{{ number_format($overviewStats['orders']['total_orders'] ?? 0) }}</div>
                        <div class="apple-stat-label">Total Orders</div>
                    </div>
                </div>
                <div class="apple-stat-card">
                    <div class="apple-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                        </svg>
                    </div>
                    <div class="apple-stat-content">
                        <div class="apple-stat-value">₱{{ number_format($overviewStats['orders']['total_revenue'] ?? 0, 0) }}</div>
                        <div class="apple-stat-label">Total Revenue</div>
                    </div>
                </div>
                <div class="apple-stat-card">
                    <div class="apple-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    </div>
                    <div class="apple-stat-content">
                        <div class="apple-stat-value">{{ number_format($overviewStats['job_orders']['total_job_orders'] ?? 0) }}</div>
                        <div class="apple-stat-label">Job Orders</div>
                    </div>
                </div>
                <div class="apple-stat-card">
                    <div class="apple-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                        </svg>
                    </div>
                    <div class="apple-stat-content">
                        <div class="apple-stat-value">{{ number_format($overviewStats['active_users'] ?? 0) }}</div>
                        <div class="apple-stat-label">Active Users</div>
                    </div>
                </div>
            </div>

                <!-- Daily Performance Chart -->
                <div class="row">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-0">
                                <h5 class="mb-0">
                                    <i class="fas fa-calendar-day me-2"></i>
                                    Last 7 Days Performance
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Date</th>
                                                <th>Orders</th>
                                                <th>Revenue</th>
                                                <th>Job Orders</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($dailyPerformance as $day)
                                                <tr>
                                                    <td>{{ \Carbon\Carbon::parse($day['date'])->format('M d, Y') }}</td>
                                                    <td>
                                                        <span class="badge bg-primary">{{ $day['order_count'] }}</span>
                                                    </td>
                                                    <td class="fw-bold">₱{{ number_format($day['order_revenue'], 2) }}</td>
                                                    <td>
                                                        <span class="badge bg-warning">{{ $day['job_order_count'] }}</span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>









                
            @elseif($activeTab === 'tracker')
                <!-- Performance Tracker Tab -->
                <!-- Summary Cards -->
                <div class="row mb-4">
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                                            <i class="fas fa-shopping-cart text-primary fs-4"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="text-muted mb-1">Total Orders</h6>
                                        <h4 class="mb-0 text-primary">{{ number_format($data->total() ?? 0) }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="bg-success bg-opacity-10 rounded-circle p-3">
                                            <i class="fas fa-dollar-sign text-success fs-4"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="text-muted mb-1">Total Revenue</h6>
                                       <h4 class="mb-0 text-success">₱{{ number_format(\App\Models\Order::whereBetween('created_at', [
    \Carbon\Carbon::parse($dateFrom)->startOfDay(),
    \Carbon\Carbon::parse($dateTo)->endOfDay()
])->whereNotIn('order_status', ['Cancelled'])->sum('order_total_amount'), 2) }}</h4>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                                            <i class="fas fa-cogs text-warning fs-4"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="text-muted mb-1">Job Orders</h6>
                                        <h4 class="mb-0 text-warning">{{ number_format($data->total() ?? 0) }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="bg-info bg-opacity-10 rounded-circle p-3">
                                            <i class="fas fa-users text-info fs-4"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="text-muted mb-1">Active Users</h6>
                                        <h4 class="mb-0 text-info">{{ count($userStats) }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">Filter Type</label>
                                        <select class="form-select" wire:model.live="filterType">
                                            <option value="orders">Orders Performance</option>
                                            <option value="job_orders">Job Orders Performance</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Date From</label>
                                        <input type="date" class="form-control" wire:model.live="dateFrom">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Date To</label>
                                        <input type="date" class="form-control" wire:model.live="dateTo">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Search</label>
                                        <input type="text" class="form-control" wire:model.live.debounce.300ms="search" 
                                               placeholder="Search {{ $filterType === 'orders' ? 'orders' : 'job orders' }}...">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Performance Data Table -->
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-0">
                                <h5 class="mb-0">
                                    <i class="fas fa-table me-2"></i>
                                    {{ $filterType === 'orders' ? 'Orders Performance' : 'Job Orders Performance' }}
                                </h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                @if($filterType === 'orders')
                                                    <th wire:click="sortBy('transaction_code')" class="cursor-pointer">
                                                        Transaction Code
                                                        <i class="fas fa-sort ms-1"></i>
                                                    </th>
                                                    <th wire:click="sortBy('users.name')" class="cursor-pointer">
                                                        Customer
                                                        <i class="fas fa-sort ms-1"></i>
                                                    </th>
                                                    <th wire:click="sortBy('products.product_name')" class="cursor-pointer">
                                                        Product
                                                        <i class="fas fa-sort ms-1"></i>
                                                    </th>
                                                    <th wire:click="sortBy('order_status')" class="cursor-pointer">
                                                        Status
                                                        <i class="fas fa-sort ms-1"></i>
                                                    </th>
                                                    <th wire:click="sortBy('order_total_amount')" class="cursor-pointer">
                                                        Amount
                                                        <i class="fas fa-sort ms-1"></i>
                                                    </th>
                                                @else
                                                    <th wire:click="sortBy('order_reference')" class="cursor-pointer">
                                                        Reference
                                                        <i class="fas fa-sort ms-1"></i>
                                                    </th>
                                                    <th wire:click="sortBy('customer_name')" class="cursor-pointer">
                                                        Customer
                                                        <i class="fas fa-sort ms-1"></i>
                                                    </th>
                                                    <th wire:click="sortBy('product')" class="cursor-pointer">
                                                        Product
                                                        <i class="fas fa-sort ms-1"></i>
                                                    </th>
                                                    <th wire:click="sortBy('status')" class="cursor-pointer">
                                                        Status
                                                        <i class="fas fa-sort ms-1"></i>
                                                    </th>
                                                    <th wire:click="sortBy('created_by')" class="cursor-pointer">
                                                        Created By
                                                        <i class="fas fa-sort ms-1"></i>
                                                    </th>
                                                @endif
                                                <th wire:click="sortBy('created_at')" class="cursor-pointer">
                                                    Date
                                                    <i class="fas fa-sort ms-1"></i>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($data as $item)
                                                <tr>
                                                    @if($filterType === 'orders')
                                                        <td>
                                                            <span class="badge bg-light text-dark">{{ $item->transaction_code }}</span>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="avatar-sm bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2">
                                                                    <i class="fas fa-user text-primary"></i>
                                                                </div>
                                                                <div>
                                                                    <h6 class="mb-0">{{ $item->user->name }}</h6>
                                                                    <small class="text-muted">{{ $item->user->email }}</small>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>{{ $item->product->product_name }}</td>
                                                        <td>
                                                            <span class="badge bg-{{ $item->order_status === 'Paid' ? 'success' : ($item->order_status === 'Pending' ? 'warning' : 'info') }}">
                                                                {{ $item->order_status }}
                                                            </span>
                                                        </td>
                                                        <td class="fw-bold">₱{{ number_format($item->order_total_amount, 2) }}</td>
                                                    @else
                                                        <td>
                                                            <span class="badge bg-light text-dark">{{ $item->order_reference }}</span>
                                                        </td>
                                                        <td>{{ $item->customer_name }}</td>
                                                        <td>{{ $item->product }}</td>
                                                        <td>
                                                            <span class="badge bg-{{ $item->status === 'completed' ? 'success' : ($item->status === 'pending' ? 'warning' : 'info') }}">
                                                                {{ ucfirst($item->status) }}
                                                            </span>
                                                        </td>
                                                        <td>{{ $item->creator->name }}</td>
                                                    @endif
                                                    <td>{{ $item->created_at->format('M d, Y H:i') }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="{{ $filterType === 'orders' ? '6' : '6' }}" class="text-center py-4">
                                                        <div class="text-muted">
                                                            <i class="fas fa-inbox fs-1 mb-3"></i>
                                                            <p>No {{ $filterType === 'orders' ? 'orders' : 'job orders' }} found for the selected period.</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="card-footer bg-white border-0">
                                {{ $data->links() }}
                            </div>
                        </div>
                    </div>

                    <!-- User Performance Stats -->
                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-0">
                                <h5 class="mb-0">
                                    <i class="fas fa-trophy me-2"></i>
                                    Top {{ $filterType === 'orders' ? 'Customers' : 'Creators' }}
                                </h5>
                            </div>
                            <div class="card-body">
                                @forelse($userStats as $index => $user)
                                    <div class="d-flex align-items-center mb-3 p-2 rounded {{ $index < 3 ? 'bg-light' : '' }}">
                                        <div class="flex-shrink-0">
                                            <div class="avatar-sm bg-{{ $index < 3 ? 'primary' : 'secondary' }} bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center">
                                                @if($index < 3)
                                                    <i class="fas fa-medal text-{{ $index === 0 ? 'warning' : ($index === 1 ? 'secondary' : 'warning') }}"></i>
                                                @else
                                                    <span class="text-{{ $index < 3 ? 'primary' : 'secondary' }} fw-bold">{{ $index + 1 }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-0">{{ $user->name }}</h6>
                                            <small class="text-muted">{{ $user->email }}</small>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge bg-{{ $index < 3 ? 'primary' : 'secondary' }}">
                                                {{ $filterType === 'orders' ? $user->orders_count . ' orders' : $user->job_orders_count . ' job orders' }}
                                            </span>
                                            @if($filterType === 'orders' && $user->orders_sum_order_total_amount)
                                                <br><small class="text-muted">₱{{ number_format($user->orders_sum_order_total_amount, 2) }}</small>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center text-muted py-4">
                                        <i class="fas fa-users fs-1 mb-3"></i>
                                        <p>No {{ $filterType === 'orders' ? 'customers' : 'creators' }} found for the selected period.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
@elseif($activeTab === 'production')
    <!-- ✅ Production Summary Tab -->
    <div class="apple-tab-content p-0">
        @livewire('admin.production-summary-page')
    </div>

            @elseif($activeTab === 'notifications')
                <!-- Order Notifications Tab -->
                <!-- Notification Summary Cards -->
                <div class="row mb-4">
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center">
                                <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                    <i class="fas fa-bell text-primary fs-4"></i>
                                </div>
                                <h3 class="text-primary mb-1">{{ $notificationStats['total_notifications'] ?? 0 }}</h3>
                                <p class="text-muted mb-0">Total Notifications</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center">
                                <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                    <i class="fas fa-exclamation-circle text-warning fs-4"></i>
                                </div>
                                <h3 class="text-warning mb-1">{{ $notificationStats['unread_notifications'] ?? 0 }}</h3>
                                <p class="text-muted mb-0">Unread Notifications</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center">
                                <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                    <i class="fas fa-check-circle text-success fs-4"></i>
                                </div>
                                <h3 class="text-success mb-1">{{ $notificationStats['order_updates'] ?? 0 }}</h3>
                                <p class="text-muted mb-0">Order Updates</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center">
                                <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                    <i class="fas fa-flag-checkered text-info fs-4"></i>
                                </div>
                                <h3 class="text-info mb-1">{{ $notificationStats['completion_alerts'] ?? 0 }}</h3>
                                <p class="text-muted mb-0">Completion Alerts</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Notification Filters -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">Notification Type</label>
                                        <select class="form-select" wire:model.live="notificationType">
                                            <option value="all">All Notifications</option>
                                            <option value="order_update">Order Updates</option>
                                            <option value="completion">Completion Alerts</option>
                                            <option value="payment">Payment Notifications</option>
                                            <option value="delivery">Delivery Notifications</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Status</label>
                                        <select class="form-select" wire:model.live="notificationStatus">
                                            <option value="all">All Status</option>
                                            <option value="unread">Unread Only</option>
                                            <option value="read">Read Only</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Date From</label>
                                        <input type="date" class="form-control" wire:model.live="notificationDateFrom">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Date To</label>
                                        <input type="date" class="form-control" wire:model.live="notificationDateTo">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Notifications List -->
                <div class="row">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">
                                        <i class="fas fa-bell me-2"></i>
                                        Order Notifications
                                    </h5>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-sm btn-primary text-white" wire:click="markAllAsRead">
                                            <i class="fas fa-check-double me-1"></i>Mark All as Read
                                        </button>
                                        <button class="btn btn-sm btn-danger text-white" wire:click="clearAllNotifications">
                                            <i class="fas fa-trash me-1 text-white"></i>Clear All
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Type</th>
                                                <th>Order</th>
                                                <th>Customer</th>
                                                <th>Message</th>
                                                <th>Status</th>
                                                <th>Date</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($notifications as $notification)
                                                <tr class="{{ !$notification->is_read ? 'table-warning' : '' }}">
                                                    <td>
                                                        <span class="badge bg-{{ $notification->type === 'order_update' ? 'primary' : ($notification->type === 'completion' ? 'success' : 'info') }} text-white">
                                                            {{ ucfirst(str_replace('_', ' ', $notification->type)) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-dark text-white">{{ $notification->order->transaction_code ?? 'N/A' }}</span>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar-sm bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2">
                                                                <i class="fas fa-user text-primary"></i>
                                                            </div>
                                                            <div>
                                                                <h6 class="mb-0">{{ $notification->order->user->name ?? 'N/A' }}</h6>
                                                                <small class="text-muted">{{ $notification->order->user->email ?? 'N/A' }}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            @if(!$notification->is_read)
                                                                <i class="fas fa-circle text-primary me-2" style="font-size: 8px;"></i>
                                                            @endif
                                                            <span>{{ $notification->message }}</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-{{ $notification->is_read ? 'success' : 'warning' }} text-white">
                                                            {{ $notification->is_read ? 'Read' : 'Unread' }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $notification->created_at->format('M d, Y H:i') }}</td>
                                                    <td>
                                                        <div class="btn-group btn-group-sm">
                                                            @if(!$notification->is_read)
                                                                <button class="btn btn-outline-primary" wire:click="markAsRead({{ $notification->id }})" title="Mark as Read">
                                                                    <i class="fas fa-eye"></i>
                                                                </button>
                                                            @endif
                                                            <button class="btn btn-light delete-btn" wire:click="deleteNotification({{ $notification->id }})" title="Delete">
                                                                <i class="fas fa-trash text-white"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center py-4">
                                                        <div class="text-muted">
                                                            <i class="fas fa-bell-slash fs-1 mb-3"></i>
                                                            <p>No notifications found for the selected criteria.</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="card-footer bg-white border-0">
                                {{ $notifications->links() }}
                            </div>
                        </div>
                    </div>
                </div>

            @else
                <!-- Detailed Reports Tab -->
                <!-- Summary Cards -->
                <div class="row mb-4">
                    <div class="col-lg-4 col-md-6 mb-3">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center">
                                <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                    <i class="fas fa-shopping-cart text-primary fs-4"></i>
                                </div>
                                <h3 class="text-primary mb-1">{{ number_format($orderStats['total_orders'] ?? 0) }}</h3>
                                <p class="text-muted mb-0">Total Orders</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-3">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center">
                                <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                    <i class="fas fa-dollar-sign text-success fs-4"></i>
                                </div>
                                <h3 class="text-success mb-1">₱{{ number_format($orderStats['total_revenue'] ?? 0, 2) }}</h3>
                                <p class="text-muted mb-0">Total Revenue</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-3">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center">
                                <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                    <i class="fas fa-cogs text-warning fs-4"></i>
                                </div>
                                <h3 class="text-warning mb-1">{{ number_format($jobOrderStats['total_job_orders'] ?? 0) }}</h3>
                                <p class="text-muted mb-0">Job Orders</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">Report Type</label>
                                        <select class="form-select" wire:model.live="reportType">
                                            <option value="orders">Orders</option>
                                            <option value="job_orders">Job Orders</option>
                                            <option value="users">Users Performance</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Date From</label>
                                        <input type="date" class="form-control" wire:model.live="dateFrom">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Date To</label>
                                        <input type="date" class="form-control" wire:model.live="dateTo">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Search</label>
                                        <input type="text" class="form-control" wire:model.live.debounce.300ms="search" 
                                               placeholder="Search {{ $reportType }}...">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Data Table -->
                <div class="row">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-0">
                                <h5 class="mb-0">
                                    <i class="fas fa-list me-2"></i>
                                    {{ ucfirst(str_replace('_', ' ', $reportType)) }} Report
                                </h5>
                            </div>
                            <div class="card-body p-0">
                                @if($reportType === 'orders')
                                    <!-- Orders Table -->
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Transaction Code</th>
                                                    <th>Customer</th>
                                                    <th>Product</th>
                                                    <th>Status</th>
                                                    <th>Amount</th>
                                                    <th>Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($data as $order)
                                                    <tr>
                                                        <td>
                                                            <span class="badge bg-light text-dark">{{ $order->transaction_code }}</span>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="avatar-sm bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2">
                                                                    <i class="fas fa-user text-primary"></i>
                                                                </div>
                                                                <div>
                                                                    <h6 class="mb-0">{{ $order->user->name }}</h6>
                                                                    <small class="text-muted">{{ $order->user->email }}</small>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>{{ $order->product->product_name }}</td>
                                                        <td>
                                                            <span class="badge bg-{{ $order->order_status === 'Paid' ? 'success' : ($order->order_status === 'Pending' ? 'warning' : 'info') }}">
                                                                {{ $order->order_status }}
                                                            </span>
                                                        </td>
                                                        <td class="fw-bold">₱{{ number_format($order->order_total_amount, 2) }}</td>
                                                        <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="6" class="text-center py-4">
                                                            <div class="text-muted">
                                                                <i class="fas fa-inbox fs-1 mb-3"></i>
                                                                <p>No orders found for the selected period.</p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                @elseif($reportType === 'job_orders')
                                    <!-- Job Orders Table -->
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Reference</th>
                                                    <th>Customer</th>
                                                    <th>Product</th>
                                                    <th>Status</th>
                                                    <th>Created By</th>
                                                    <th>Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($data as $jobOrder)
                                                    <tr>
                                                        <td>
                                                            <span class="badge bg-light text-dark">{{ $jobOrder->order_reference }}</span>
                                                        </td>
                                                        <td>{{ $jobOrder->customer_name }}</td>
                                                        <td>{{ $jobOrder->product }}</td>
                                                        <td>
                                                            <span class="badge bg-{{ $jobOrder->status === 'completed' ? 'success' : ($jobOrder->status === 'pending' ? 'warning' : 'info') }}">
                                                                {{ ucfirst($jobOrder->status) }}
                                                            </span>
                                                        </td>
                                                        <td>{{ $jobOrder->creator->name }}</td>
                                                        <td>{{ $jobOrder->created_at->format('M d, Y H:i') }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="6" class="text-center py-4">
                                                            <div class="text-muted">
                                                                <i class="fas fa-inbox fs-1 mb-3"></i>
                                                                <p>No job orders found for the selected period.</p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <!-- Users Performance Table -->
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>User</th>
                                                    <th>Orders Count</th>
                                                    <th>Total Spent</th>
                                                    <th>Avg Order Value</th>
                                                    <th>Last Order</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($data as $user)
                                                    <tr>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="avatar-sm bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2">
                                                                    <i class="fas fa-user text-primary"></i>
                                                                </div>
                                                                <div>
                                                                    <h6 class="mb-0">{{ $user->name }}</h6>
                                                                    <small class="text-muted">{{ $user->email }}</small>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-primary">{{ $user->orders_count }}</span>
                                                        </td>
                                                        <td class="fw-bold">₱{{ number_format($user->orders_sum_order_total_amount ?? 0, 2) }}</td>
                                                        <td>₱{{ number_format(($user->orders_sum_order_total_amount ?? 0) / max($user->orders_count, 1), 2) }}</td>
                                                        <td>
                                                            @if($user->orders->count() > 0)
                                                                {{ $user->orders->first()->created_at->format('M d, Y') }}
                                                            @else
                                                                N/A
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="5" class="text-center py-4">
                                                            <div class="text-muted">
                                                                <i class="fas fa-inbox fs-1 mb-3"></i>
                                                                <p>No users found for the selected period.</p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                            <div class="card-footer bg-white border-0">
                                {{ $data->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

    <style>
        /* Apple Design System for Performance Management */
        .apple-performance-container {
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'SF Pro Text', system-ui, sans-serif;
            background: #f5f5f7;
            min-height: 100vh;
            padding: 2rem;
        }

        /* Header Section */
        .apple-page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 2rem;
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.04);
        }

        .apple-page-title h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1d1d1f;
            margin-bottom: 0.5rem;
        }

        .apple-page-subtitle {
            font-size: 1.1rem;
            color: #86868b;
            margin: 0;
        }

        .apple-page-stats {
            display: flex;
            gap: 1.5rem;
        }

        .apple-stat-card {
            background: linear-gradient(135deg, #007aff, #5856d6);
            color: white;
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
            color: white;
            margin-bottom: 0.25rem;
        }

        .apple-stat-label {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.8);
            font-weight: 500;
        }

        /* Actions Section */
        .apple-actions-section {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.04);
        }

        .apple-actions-content {
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }

        .apple-action-buttons {
            display: flex;
            gap: 1rem;
        }

        /* Tabs */
        .apple-tabs-container {
            background: white;
            border-radius: 20px;
            padding: 1rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.04);
        }

        .apple-tabs {
            display: flex;
            gap: 0.5rem;
        }

        .apple-tab {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 1rem 1.5rem;
            border: none;
            background: transparent;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 500;
            color: #86868b;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
        }

        .apple-tab:hover {
            background: #f2f2f7;
            color: #1d1d1f;
        }

        .apple-tab.active {
            background: #007aff;
            color: white;
            box-shadow: 0 4px 12px rgba(0, 122, 255, 0.3);
        }

        .apple-tab-icon {
            width: 20px;
            height: 20px;
        }

        .apple-badge {
            background: #ff3b30;
            color: white;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.25rem 0.5rem;
            border-radius: 10px;
            margin-left: 0.5rem;
        }

        /* Tab Content */
        .apple-tab-content {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.04);
        }

        /* Overview Grid */
        .apple-overview-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .apple-overview-grid .apple-stat-card {
            display: flex;
            align-items: center;
            text-align: left;
            padding: 1.5rem;
        }

        .apple-stat-icon {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            flex-shrink: 0;
        }

        .apple-stat-icon svg {
            width: 30px;
            height: 30px;
            color: white;
        }

        .apple-stat-content {
            flex: 1;
        }

        /* Buttons */
        .apple-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 1rem 2rem;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: inherit;
            white-space: nowrap;
        }

        .apple-btn-icon {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .apple-btn-primary {
            background: #007aff;
            color: white;
        }

        .apple-btn-primary:hover {
            background: #0056cc;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 122, 255, 0.3);
        }

        .apple-btn-success {
            background: #34c759;
            color: white;
        }

        .apple-btn-success:hover {
            background: #28a745;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(52, 199, 89, 0.3);
        }

        .apple-btn-secondary {
            background: #6c757d;
            color: white;
        }

        .apple-btn-secondary:hover {
            background: #495057;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(108, 117, 125, 0.3);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .apple-performance-container {
                padding: 1rem;
            }
            
            .apple-page-header {
                flex-direction: column;
                gap: 1.5rem;
            }
            
            .apple-page-stats {
                width: 100%;
                justify-content: space-between;
            }
            
            .apple-tabs {
                flex-wrap: wrap;
            }
            
            .apple-overview-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <script>
        document.addEventListener('livewire:init', function() {
            // Toastr notification support
            Livewire.on('toastr', (event) => {
                if (typeof toastr !== 'undefined') {
                    toastr[event.type](event.message);
                } else {
                    // Fallback to alert if toastr is not available
                    alert(event.message);
                }
            });
        });
    </script>
</div>
