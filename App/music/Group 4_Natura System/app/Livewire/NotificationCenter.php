<?php

namespace App\Livewire;

use App\Models\OrderNotification;
use App\Models\JobOrderNotification;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class NotificationCenter extends Component
{

    public $showNotifications = false;
    public $unreadCount = 0;
    public $notificationType = 'all';
    public $perPage = 10;
    public $search = '';
    public $filterStatus = 'all';

    protected $listeners = [
        'notification.received' => 'refreshNotifications',
        'refreshNotifications' => 'refreshNotifications',
        'toggleNotifications' => 'toggleNotifications'
    ];

    public function mount()
    {
        $this->loadUnreadCount();
        
        // Create sample notifications if none exist (for testing)
        $this->createSampleNotifications();
    }

    /**
     * Create sample notifications for testing
     */
    private function createSampleNotifications()
    {
        try {
            $existingNotifications = OrderNotification::count();
            
            if ($existingNotifications === 0) {
                // Create sample order notification
                OrderNotification::create([
                    'order_id' => null,
                    'type' => 'order_update',
                    'title' => 'New Order Received',
                    'message' => 'A new order has been placed by a customer.',
                    'is_read' => false,
                    'metadata' => [
                        'order_code' => 'AJM-SAMPLE001',
                        'customer_name' => 'Sample Customer',
                        'created_at' => now()->toISOString()
                    ]
                ]);

                // Create sample job order notification
                if (Schema::hasTable('job_order_notifications')) {
                    JobOrderNotification::create([
                        'job_order_id' => null,
                        'type' => 'job_order_update',
                        'title' => 'Job Order Created',
                        'message' => 'A new job order has been created for production.',
                        'is_read' => false,
                        'metadata' => [
                            'job_order_reference' => 'JO-SAMPLE001',
                            'customer_name' => 'Sample Customer',
                            'created_at' => now()->toISOString()
                        ]
                    ]);
                }

                \Log::info('Sample notifications created for testing');
            }
        } catch (\Exception $e) {
            \Log::warning("Failed to create sample notifications: " . $e->getMessage());
        }
    }

    public function toggleNotifications()
    {
        \Log::info('=== TOGGLE NOTIFICATIONS CALLED ===');
        \Log::info('Current state: ' . ($this->showNotifications ? 'open' : 'closed'));
        \Log::info('Unread count: ' . $this->unreadCount);
        
        $this->showNotifications = !$this->showNotifications;
        
        if ($this->showNotifications) {
            // Reset filters to show all notifications when opening
            $this->search = '';
            $this->notificationType = 'all';
            $this->filterStatus = 'all';
            $this->perPage = 10;
            $this->loadUnreadCount();
            \Log::info('Loading unread count after opening and resetting filters');
        }
        
        \Log::info('New state: ' . ($this->showNotifications ? 'open' : 'closed'));
        \Log::info('=== TOGGLE NOTIFICATIONS COMPLETED ===');
    }

    public function closeNotifications()
    {
        \Log::info('=== CLOSE NOTIFICATIONS CALLED ===');
        $this->showNotifications = false;
    }


    public function loadUnreadCount()
    {
        try {
            $notificationService = app(NotificationService::class);
            $this->unreadCount = $notificationService->getUnreadCount(auth()->user());
        } catch (\Exception $e) {
            \Log::warning("Failed to load unread count: " . $e->getMessage());
            $this->unreadCount = 0;
        }
    }

    public function refreshNotifications()
    {
        $this->loadUnreadCount();
        $this->render();
    }

    public function markAsRead($notificationId, $type)
    {
        $notificationService = app(NotificationService::class);
        $success = $notificationService->markAsRead($notificationId, $type);
        
        if ($success) {
            $this->loadUnreadCount();
            $this->dispatch('toastr', data: [
                'type' => 'success',
                'message' => 'Notification marked as read'
            ]);
        }
    }

    public function markAllAsRead()
    {
        try {
            OrderNotification::where('is_read', false)->update(['is_read' => true, 'read_at' => now()]);
        } catch (\Exception $e) {
            \Log::warning("Failed to mark order notifications as read: " . $e->getMessage());
        }
        
        try {
            if (Schema::hasTable('job_order_notifications')) {
                JobOrderNotification::where('is_read', false)->update(['is_read' => true, 'read_at' => now()]);
            }
        } catch (\Exception $e) {
            \Log::warning("Failed to mark job order notifications as read: " . $e->getMessage());
        }
        
        $this->loadUnreadCount();
        $this->dispatch('toastr', data: [
            'type' => 'success',
            'message' => 'All notifications marked as read'
        ]);
    }

    /**
     * Test method to create a sample notification
     */
    public function createTestNotification()
    {
        try {
            OrderNotification::create([
                'order_id' => null,
                'type' => 'order_update',
                'title' => 'Test Notification',
                'message' => 'This is a test notification to verify the system is working.',
                'is_read' => false,
                'metadata' => [
                    'test' => true,
                    'created_at' => now()->toISOString()
                ]
            ]);

            $this->loadUnreadCount();
            $this->dispatch('toastr', data: [
                'type' => 'success',
                'message' => 'Test notification created successfully!'
            ]);
        } catch (\Exception $e) {
            $this->dispatch('toastr', data: [
                'type' => 'error',
                'message' => 'Failed to create test notification: ' . $e->getMessage()
            ]);
        }
    }

    public function getNotifications()
    {
        \Log::info('=== GETTING NOTIFICATIONS FOR DROPDOWN ===');
        \Log::info('Notification type filter: ' . $this->notificationType);
        \Log::info('Search: ' . $this->search);
        \Log::info('Filter status: ' . $this->filterStatus);
        \Log::info('Per page: ' . $this->perPage);
        
        try {
            $notificationService = app(NotificationService::class);
            
            $filters = [
                'search' => $this->search,
                'filterType' => $this->notificationType,
                'filterStatus' => $this->filterStatus,
            ];
            
            $notifications = $notificationService->getNotificationsForDropdown($filters, $this->perPage);
            
            \Log::info('Total notifications count: ' . $notifications->count());
            
            // Debug: Show first few notifications
            foreach($notifications->take(3) as $index => $notification) {
                \Log::info("Notification $index: " . json_encode($notification));
            }

            \Log::info('Final notifications count: ' . $notifications->count());
            return $notifications;
        } catch (\Exception $e) {
            \Log::error("Failed to load notifications: " . $e->getMessage());
            return collect();
        }
    }

    /**
     * Get admin URL for notification type
     */
    private function getAdminUrl(string $type, $id = null): string
    {
        return match($type) {
            'order', 'order_update', 'delivery', 'payment', 'completion', 'cancellation', 'return_request' => route('admin.orders'),
            'job_order', 'job_order_update', 'job_order_completion', 'job_order_cancellation' => route('admin.job-orders'),
            'sales_activity' => route('admin.product-sales'),
            default => route('admin.dashboard')
        };
    }

    public function render()
    {
        $notifications = $this->getNotifications();
        
        return view('livewire.notification-center', [
            'notifications' => $notifications
        ]);
    }
}
