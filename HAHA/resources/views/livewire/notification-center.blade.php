<div class="notification-center">
    <!-- Notification Bell (using working button approach) -->
    <button wire:click="toggleNotifications" class="btn btn-sm btn-outline-light position-relative"
        onclick="console.log('=== NOTIFICATION BELL CLICKED ==='); console.log('Show notifications:', {{ $showNotifications ? 'true' : 'false' }}); console.log('Unread count:', {{ $unreadCount }});">
        <i class="fas fa-bell"></i>
        @if($unreadCount > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ $unreadCount }}
            </span>
        @endif
    </button>

    <!-- Notifications Dropdown -->
    @if($showNotifications)
        <div class="notification-dropdown notification-dropdown-enter">
            <div class="notification-header">
                <h6 class="notification-title">Notifications</h6>
                <div class="notification-actions">
                    <button wire:click="markAllAsRead" class="btn btn-sm btn-outline-primary"
                        style="color: white !important;">
                        Mark All Read
                    </button>
                    <button wire:click="toggleNotifications" class="btn btn-sm btn-outline-secondary"
                        style="color: white !important;" onclick="fadeOutNotifications()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>

            <div class="notification-filters">
                <div class="row mb-2">
                    <div class="col-12">
                        <input type="text" wire:model.live.debounce.300ms="search" class="form-control form-control-sm"
                            placeholder="Search notifications...">
                    </div>
                </div>
                <div class="row">
                    <div class="col-4">
                        <select wire:model.live="notificationType" class="form-select form-select-sm">
                            <option value="all">All Types</option>
                            <option value="order_update">Order Updates</option>
                            <option value="job_order_update">Job Order Updates</option>
                            <option value="return_request">Return Requests</option>
                            <option value="sales_activity">Sales Activities</option>
                            <option value="cancelled_order">Cancelled Orders</option>
                            <option value="feedback">Feedback / Testimonials</option>

                        </select>

                    </div>
                    <div class="col-4">
                        <select wire:model.live="filterStatus" class="form-select form-select-sm">
                            <option value="all">All Status</option>
                            <option value="unread">Unread</option>
                            <option value="read">Read</option>
                        </select>
                    </div>
                    <div class="col-4">
                        <select wire:model.live="perPage" class="form-select form-select-sm">
                            <option value="5">5 per page</option>
                            <option value="10">10 per page</option>
                            <option value="15">15 per page</option>
                            <option value="25">25 per page</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="notification-list">
                @forelse($notifications as $notification)
                    <div class="notification-item {{ $notification['is_read'] ? 'read' : 'unread' }}"
                        wire:click="markAsRead({{ $notification['id'] }}, '{{ $notification['type'] }}')">
                        <div class="notification-icon">
                            @if(in_array($notification['type'], ['order', 'order_update']))
                                <i class="fas fa-shopping-cart text-primary"></i>

                            @elseif(in_array($notification['type'], ['job_order', 'job_order_update']))
                                <i class="fas fa-cogs text-info"></i>

                            @elseif(in_array($notification['type'], ['sales_activity', 'new_order', 'repurchase']))
                                <i class="fas fa-chart-line text-success"></i>

                            @elseif($notification['type'] === 'cancelled_order')
                                <i class="fas fa-times-circle text-danger"></i>

                            @elseif($notification['type'] === 'feedback')
                                <i class="fas fa-comment-dots text-warning"></i>

                            @elseif($notification['type'] === 'refund_request')
                                <i class="fas fa-undo text-pink"></i>

                            @elseif(in_array($notification['type'], ['delivery', 'completion']))
                                <i class="fas fa-truck text-teal"></i>

                            @elseif($notification['type'] === 'return_request')
                                <i class="fas fa-exchange-alt text-orange"></i>

                            @else
                                <i class="fas fa-bell text-secondary"></i>
                            @endif
                        </div>

                        <div class="notification-content">
                            <div class="notification-title">
                                {{ $notification['title'] }}
                                @if(!$notification['is_read'])
                                    <span class="badge badge-danger badge-sm ml-1">New</span>
                                @endif
                            </div>
                            <div class="notification-message">{{ $notification['message'] }}</div>
                            <div class="notification-meta">
                                <span class="notification-time">
                                    <i class="fas fa-clock mr-1"></i>
                                    {{ $notification['created_at']->diffForHumans() }}
                                    @if(isset($notification['read_at']) && $notification['read_at'])
                                        | Read {{ $notification['read_at']->diffForHumans() }}
                                    @endif
                                </span>
                                @if($notification['type'] === 'order' && $notification['order_code'])
                                    <span class="notification-code">#{{ $notification['order_code'] }}</span>
                                @elseif($notification['type'] === 'job_order' && $notification['job_order_reference'])
                                    <span class="notification-code">#{{ $notification['job_order_reference'] }}</span>
                                @endif
                            </div>
                            @if(isset($notification['customer_name']) && $notification['customer_name'])
                                <div class="notification-customer">
                                    <small class="text-muted">
                                        <i class="fas fa-user mr-1"></i>
                                        {{ $notification['customer_name'] }}
                                    </small>
                                </div>
                            @endif
                            @if(isset($notification['product_name']) && $notification['product_name'])
                                <div class="notification-product">
                                    <small class="text-muted">
                                        <i class="fas fa-box mr-1"></i>
                                        {{ $notification['product_name'] }}
                                    </small>
                                </div>
                            @endif
                            @if(isset($notification['admin_url']))
                                <div class="notification-action">
                                    <a href="{{ $notification['admin_url'] }}" class="btn btn-sm btn-outline-primary"
                                        onclick="event.stopPropagation();"
                                        style="color: white !important; border-color: white !important;">
                                        <i class="fas fa-external-link-alt"></i> View Details
                                    </a>
                                </div>
                            @endif
                        </div>
                        @if(!$notification['is_read'])
                            <div class="notification-dot"></div>
                        @endif
                    </div>
                @empty
                    <div class="notification-empty">
                        <i class="fas fa-bell-slash"></i>
                        <p>No notifications found</p>
                    </div>
                @endforelse
            </div>

            <div class="notification-footer">
                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('notifications') }}" class="btn btn-sm btn-link" style="color: white !important;">View
                        All Notifications</a>
                    <button wire:click="createTestNotification" class="btn btn-sm btn-outline-success"
                        style="color: white !important;">
                        <i class="fas fa-plus"></i> Test
                    </button>
                </div>
            </div>
        </div>
    @endif

    <script>
        function fadeOutNotifications() {
            const notificationDropdown = document.querySelector('.notification-dropdown');
            if (notificationDropdown) {
                // Add exit class for animation
                notificationDropdown.classList.remove('notification-dropdown-enter');
                notificationDropdown.classList.add('notification-dropdown-exit');

                // Wait for animation to complete, then close
                setTimeout(() => {
                    if (typeof Livewire !== 'undefined') {
                        Livewire.dispatch('closeNotifications');
                    }
                }, 250);
            }
        }
    </script>

    <style>
        .notification-center {
            position: relative;
            display: inline-block;
            z-index: 10000;
        }

        .notification-bell {
            position: relative;
            cursor: pointer;
            padding: 8px 12px;
            border-radius: 8px;
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            transition: background-color 0.2s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            z-index: 10001;
            pointer-events: auto;
        }

        .notification-bell:hover {
            background: #e9ecef;
        }

        .notification-bell i {
            font-size: 18px;
            color: #6c757d;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .notification-dropdown {
            position: fixed;
            top: 60px;
            right: 20px;
            width: 400px;
            max-height: 500px;
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            z-index: 9999;
            margin-top: 8px;
            overflow: hidden;
            opacity: 0;
            transform: translateY(-8px) scale(0.98);
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .notification-dropdown-enter {
            opacity: 1;
            transform: translateY(0) scale(1);
            animation: smoothFadeIn 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes smoothFadeIn {
            0% {
                opacity: 0;
                transform: translateY(-8px) scale(0.98);
            }

            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .notification-dropdown-exit {
            opacity: 0;
            transform: translateY(-8px) scale(0.98);
            animation: smoothFadeOut 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes smoothFadeOut {
            0% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }

            100% {
                opacity: 0;
                transform: translateY(-8px) scale(0.98);
            }
        }

        .notification-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 20px;
            border-bottom: 1px solid #e9ecef;
            background: #f8f9fa;
        }

        .notification-title {
            margin: 0;
            font-size: 16px;
            font-weight: 600;
            color: #1d1d1f;
        }

        .notification-actions {
            display: flex;
            gap: 8px;
        }

        .notification-filters {
            padding: 12px 20px;
            border-bottom: 1px solid #e9ecef;
        }

        .notification-list {
            max-height: 300px;
            overflow-y: auto;
        }

        .notification-action {
            margin-top: 8px;
        }

        .notification-action .btn {
            font-size: 11px;
            padding: 4px 8px;
            border-radius: 4px;
            text-decoration: none;
            color: white !important;
            border-color: white !important;
            background-color: transparent !important;
        }

        .notification-action .btn:hover {
            color: white !important;
            border-color: white !important;
            background-color: rgba(255, 255, 255, 0.1) !important;
            transform: none;
            box-shadow: none;
        }

        .notification-item {
            display: flex;
            align-items: flex-start;
            padding: 16px 20px;
            border-bottom: 1px solid #f1f3f4;
            cursor: pointer;
            transition: background-color 0.2s ease;
            position: relative;
        }

        .notification-item:hover {
            background: #f8f9fa;
        }

        .notification-item.unread {
            background: #f0f8ff;
            border-left: 3px solid #007aff;
        }

        .notification-item.read {
            opacity: 0.7;
        }

        .notification-icon {
            margin-right: 12px;
            margin-top: 2px;
            flex-shrink: 0;
        }

        .notification-icon i {
            font-size: 16px;
        }

        .notification-content {
            flex: 1;
            min-width: 0;
        }

        .notification-title {
            font-size: 14px;
            font-weight: 600;
            color: #1d1d1f;
            margin-bottom: 4px;
            line-height: 1.3;
        }

        .notification-message {
            font-size: 13px;
            color: #6c757d;
            margin-bottom: 8px;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .notification-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            color: #86868b;
        }

        .notification-code {
            background: #e9ecef;
            padding: 2px 6px;
            border-radius: 4px;
            font-family: monospace;
        }

        .notification-customer,
        .notification-product {
            margin-top: 4px;
            font-size: 11px;
        }

        .notification-customer i,
        .notification-product i {
            color: #6c757d;
        }

        .notification-dot {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 8px;
            height: 8px;
            background: #007aff;
            border-radius: 50%;
        }

        .notification-empty {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
        }

        .notification-empty i {
            font-size: 32px;
            margin-bottom: 12px;
            opacity: 0.5;
        }

        .notification-empty p {
            margin: 0;
            font-size: 14px;
        }

        .notification-footer {
            padding: 16px 20px 12px 20px;
            /* Increase the top padding for more space */
            border-top: 1px solid #e9ecef;
            text-align: center;
            background: #f8f9fa;
            margin-top: -10px;
            /* Adjust upward movement */
        }


        /* Responsive Design */
        @media (max-width: 768px) {
            .notification-dropdown {
                width: 320px;
                right: 10px;
            }
        }

        @media (max-width: 480px) {
            .notification-dropdown {
                width: 280px;
                right: 5px;
            }
        }
    </style>

    <script>
        // Prevent multiple event listeners
        if (!window.notificationCenterInitialized) {
            window.notificationCenterInitialized = true;

            // Add click event listener for debugging
            document.addEventListener('DOMContentLoaded', function () {
                const notificationBell = document.querySelector('.notification-bell');
                if (notificationBell) {
                    notificationBell.addEventListener('click', function (e) {
                        console.log('=== DIRECT CLICK EVENT FIRED ===');
                        console.log('Event target:', e.target);
                        console.log('Event current target:', e.currentTarget);
                        console.log('Event type:', e.type);
                    });
                }
            });

            // Add CSS for smooth fade out animation
            const style = document.createElement('style');
            style.textContent = `
                @keyframes smoothFadeOut {
                    0% { 
                        opacity: 1; 
                        transform: translateY(0) scale(1);
                    }
                    100% { 
                        opacity: 0; 
                        transform: translateY(-8px) scale(0.98);
                    }
                }
            `;
            document.head.appendChild(style);
        }

        // Handle click outside to close dropdown
        function handleClickOutside(event) {
            const notificationCenter = document.querySelector('.notification-center');
            const notificationDropdown = document.querySelector('.notification-dropdown');

            if (notificationCenter && notificationDropdown &&
                !notificationCenter.contains(event.target) &&
                notificationDropdown.style.display !== 'none') {

                // Add smooth fade out animation before closing
                notificationDropdown.style.animation = 'smoothFadeOut 0.25s cubic-bezier(0.4, 0, 0.2, 1) forwards';

                setTimeout(() => {
                    Livewire.dispatch('closeNotifications');
                }, 250);
            }
        }

        // Remove existing event listener to prevent duplicates
        document.removeEventListener('click', handleClickOutside);

        // Add event listener
        document.addEventListener('click', handleClickOutside);

        // Handle Livewire navigation
        document.addEventListener('livewire:navigated', function () {
            // Re-attach event listener after navigation
            setTimeout(() => {
                document.removeEventListener('click', handleClickOutside);
                document.addEventListener('click', handleClickOutside);
            }, 100);
        });
    </script>
</div>