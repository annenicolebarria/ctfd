<?php

namespace App\Livewire\Notifications;

use App\Models\OrderNotification;
use App\Models\JobOrderNotification;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;

class Index extends Component
{
    use WithPagination;

    #[Title('All Notifications')]

    public $perPage = 15;
    public $search = '';
    public $filterType = 'all';
    public $filterStatus = 'all';
    public $sortBy = 'created_at';
    public $sortDirection = 'desc';
    public $page = 1;

    public function mount()
    {
        \Log::info('=== NOTIFICATIONS PAGE MOUNTED ===');
    }

    public function markAsRead($notificationId, $type)
    {
        try {
            if ($type === 'order') {
                $notification = OrderNotification::find($notificationId);
            } else {
                $notification = JobOrderNotification::find($notificationId);
            }

            if ($notification) {
                $notification->update([
                    'is_read' => true,
                    'read_at' => now()
                ]);

                $this->dispatch('toastr', data: [
                    'type' => 'success',
                    'message' => 'Notification marked as read'
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('Error marking notification as read: ' . $e->getMessage());
            $this->dispatch('toastr', data: [
                'type' => 'error',
                'message' => 'Error updating notification'
            ]);
        }
    }

    public function markAllAsRead()
    {
        try {
            OrderNotification::where('is_read', false)->update([
                'is_read' => true,
                'read_at' => now()
            ]);

            if (Schema::hasTable('job_order_notifications')) {
                JobOrderNotification::where('is_read', false)->update([
                    'is_read' => true,
                    'read_at' => now()
                ]);
            }

            $this->dispatch('toastr', data: [
                'type' => 'success',
                'message' => 'All notifications marked as read'
            ]);
        } catch (\Exception $e) {
            \Log::error('Error marking all notifications as read: ' . $e->getMessage());
            $this->dispatch('toastr', data: [
                'type' => 'error',
                'message' => 'Error updating notifications'
            ]);
        }
    }

    public function deleteNotification($notificationId, $type)
    {
        try {
            if ($type === 'order') {
                $notification = OrderNotification::find($notificationId);
            } else {
                $notification = JobOrderNotification::find($notificationId);
            }

            if ($notification) {
                $notification->delete();
                $this->dispatch('toastr', data: [
                    'type' => 'success',
                    'message' => 'Notification deleted'
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('Error deleting notification: ' . $e->getMessage());
            $this->dispatch('toastr', data: [
                'type' => 'error',
                'message' => 'Error deleting notification'
            ]);
        }
    }

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function render()
    {
        try {
            \Log::info('=== RENDERING NOTIFICATIONS PAGE ===');
            \Log::info('Search: ' . $this->search);
            \Log::info('Filter Type: ' . $this->filterType);
            \Log::info('Filter Status: ' . $this->filterStatus);
            \Log::info('Current page: ' . $this->page);
            \Log::info('Per page: ' . $this->perPage);

            $notificationService = app(NotificationService::class);

            $filters = [
                'search' => $this->search,
                'filterType' => $this->filterType,
                'filterStatus' => $this->filterStatus,
                'sortBy' => $this->sortBy,
                'sortDirection' => $this->sortDirection,
            ];

            $notifications = $notificationService->getAllNotifications($filters, $this->perPage, $this->page ?: 1);

            \Log::info('=== NOTIFICATION DATA DEBUG ===');
            \Log::info('Total notifications count: ' . $notifications->count());
            \Log::info('Total items: ' . $notifications->total());
            \Log::info('Current page: ' . $notifications->currentPage());
            \Log::info('Per page: ' . $notifications->perPage());
            \Log::info('Has links method: ' . (method_exists($notifications, 'links') ? 'YES' : 'NO'));

            // Debug first few notifications
            foreach ($notifications->take(3) as $index => $notification) {
                \Log::info("Notification $index: " . json_encode($notification));
            }

        } catch (\Exception $e) {
            \Log::error('Error loading notifications: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            $this->dispatch('toastr', data: [
                'type' => 'error',
                'message' => 'Error loading notifications: ' . $e->getMessage()
            ]);

            // Create empty paginator on error
            $notifications = new \Illuminate\Pagination\LengthAwarePaginator(
                collect(),
                0,
                $this->perPage,
                1,
                [
                    'path' => request()->url(),
                    'pageName' => 'page',
                ]
            );
        }

        return view('livewire.notifications.index', [
            'notifications' => $notifications
        ]);
    }

    /**
     * Get admin URL for notification type
     */
    private function getAdminUrl(string $type, $id = null): string
    {
        return match ($type) {
            'order', 'order_update', 'delivery', 'payment', 'completion', 'cancellation', 'return_request' => route('admin.orders'),
            'job_order', 'job_order_update', 'job_order_completion', 'job_order_cancellation' => route('admin.job-orders'),
            'sales_activity' => route('admin.product-sales'),
            default => route('admin.dashboard')
        };
    }


    // 🔄 Refresh list when dropdowns change
    public function updatedFilterType()
    {
        $this->resetPage();
    }

    public function updatedFilterStatus()
    {
        $this->resetPage();
    }

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

}
