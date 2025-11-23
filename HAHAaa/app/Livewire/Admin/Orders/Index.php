<?php

namespace App\Livewire\Admin\Orders;

use App\Events\ProcessOrder;
use App\Models\Order;
use App\Models\QualityControlIssue;
use App\Services\NotificationService;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    #[Title('Orders')]

    public $perPage = 5;
    public $search;
    public $filterStatus = 'All';
    public $sortBy = 'orders.created_at';
    public $sortDirection = 'desc';
    public $showCancelModal = false;
    public $selectedOrderId;
    public $cancelReason;
    public $courier;
    public $courier_admin_id;
    public $courierAdmins = [];

    protected $rules = [
        'cancelReason' => 'required|min:10',
        'courier' => 'required|string',
        'courier_admin_id' => 'required|exists:users,id',
    ];

    public function mount()
    {
        $this->courierAdmins = \App\Models\User::role('admin')->get();
    }
    public function ordersStatus($id, $status, $message)
    {
        $order = Order::with('product')->findOrFail($id);

        if ($order->order_status == 'Cancelled') {
            $this->dispatch('alert', alerts: [
                'title' => 'Sorry',
                'type' => 'warning',
                'message' => 'The order does not exist or has been cancelled by the user.'
            ]);
            return;
        }

        // When status is "To Deliver", open courier modal
        if ($status === 'To Deliver') {
            $this->openCourierModal($id);
            return;
        }

        // Map each status to its tracking timestamp column
        $timestampFields = [
            'Processing Order' => 'processed_at',
            'To Deliver' => 'to_deliver_at',
            'Shipped Out' => 'shipped_out_at',
            'Delivered' => 'delivered_at',
            'Paid' => 'paid_at',
            'Complete' => 'completed_at',
        ];

        $updateData = ['order_status' => $status];

        // Add current timestamp automatically
        if (isset($timestampFields[$status])) {
            $updateData[$timestampFields[$status]] = now();
        }

        $oldStatus = $order->order_status;
        $order->update($updateData);

        // Send notification for order status change
        $notificationService = app(\App\Services\NotificationService::class);
        $notificationService->notifyOrderProgress($order, $status, $message, [
            'old_status' => $oldStatus,
            'changed_by' => auth()->user()->name,
            'changed_at' => now()->toISOString()
        ]);

        // UI feedback
        $this->dispatch('toastr', data: [
            'type' => 'success',
            'message' => $message,
        ]);

        if ($status === 'Paid') {
            $this->dispatch('paidSettlement');
        }

        if ($status === 'Complete') {
            $this->dispatch('orderCompleted');
        }

        // Broadcast event
        \App\Events\ProcessOrder::dispatch($order, $status, $message);
    }


    #[On('processOrder')]
    public function processOrder($id)
    {
        $this->ordersStatus($id, 'Processing Order', 'The order is now processing.');
    }

    #[On('markAsDeliver')]
    public function markAsDeliver($id)
    {
        $this->ordersStatus($id, 'To Deliver', 'The order is on going to deliver.');
    }
    #[On('markAsShippedOut')]
    public function markAsShippedOut($id)
    {
        $this->ordersStatus($id, 'Shipped Out', 'The order has been shipped out.');
    }

    #[On('markAsDelivered')]
    public function markAsDelivered($id)
    {
        $this->ordersStatus($id, 'Delivered', 'The order is now delivered.');
    }

    #[On('markAsPaid')]
    public function markAsPaid($id)
    {
        $this->ordersStatus($id, 'Paid', 'The order is now paid.');
        // Force refresh to show Mark Completed button
        $this->dispatch('$refresh');
    }

    #[On('markAsCompleted')]
    public function markAsCompleted($id)
    {
        $this->ordersStatus($id, 'Complete', 'The order is now completed.');

        // Refresh Livewire state
        $this->dispatch('$refresh');

        // ✅ Send notification
        $notificationService = app(\App\Services\NotificationService::class);
        $notificationService->notifyProductSalesActivity(
            'new_sale_added',
            [
                'order_id' => $id,
                'completed_by' => auth()->user()->name,
                'completed_at' => now()->toISOString(),
            ],
            "A new order (ID: {$id}) has been completed and added to Product Sales."
        );

        // ✅ Redirect to Product Sales in real-time
        $this->dispatch('redirectToSales');
    }



    public function sortItemBy($field)
    {
        $this->sortBy = $field;

        if ($this->sortDirection === 'asc') {
            $this->sortDirection = 'desc';
        } else {

            $this->sortDirection = 'asc';
        }
    }

    #[On('cancelOrderByUser')]
    #[On('repurchaseAndSubmitRating')]
    #[On('placeOrderByUser')]
    public function orderDetails()
    {
        $orders = Order::query()
            ->select('orders.*')
            ->with(['product', 'user', 'courierAdmin'])
            ->join('products', 'orders.product_id', '=', 'products.id')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->where(function ($query) {
                $query->where('transaction_code', 'like', '%' . $this->search . '%')
                    ->orWhere('order_status', 'like', '%' . $this->search . '%')
                    ->orWhereHas('product', function ($subQuery) {
                        $subQuery->where('product_name', 'like', '%' . $this->search . '%');
                    })
                    ->orWhereHas('user', function ($subQuery) {
                        $subQuery->where('name', 'like', '%' . $this->search . '%');
                    });
            });

        if ($this->filterStatus !== 'All') {
            $orders->where('order_status', $this->filterStatus);
        } else {
            // For "All" status, exclude only cancelled and completed orders from main view
            // Keep Paid orders visible so they can be marked as Completed
            $orders->whereNotIn('order_status', ['Cancelled', 'Complete']);
        }

        $orders = $orders->orderBy($this->sortBy, $this->sortDirection)
            ->paginate($this->perPage);

        $grandTotal = $orders->sum('order_total_amount');

        return compact('orders', 'grandTotal');
    }

    public function openCancelModal($orderId)
    {
        $this->selectedOrderId = $orderId;
        $this->showCancelModal = true;
    }

    public function cancelOrder()
    {
        $this->validate();

        $order = Order::findOrFail($this->selectedOrderId);

        if ($order->order_status == 'Cancelled') {
            $this->dispatch('alert', alerts: [
                'title' => 'Sorry',
                'type' => 'warning',
                'message' => 'This order has already been cancelled'
            ]);
            return;
        }

        $oldStatus = $order->order_status;
        $order->update([
            'order_status' => 'Cancelled',
            'return_status' => 'cancelled_by_admin',
            'return_reason' => $this->cancelReason,
            'return_processed_at' => now(),
            'return_processed_by' => auth()->id(),
            'cancellation_reason' => $this->cancelReason,
            'cancellation_category' => 'customer_service'
        ]);

        // Create Quality Control Issue
        QualityControlIssue::create([
            'order_id' => $order->id,
            'user_id' => $order->user_id,
            'issue_type' => 'cancellation',
            'category' => 'customer_service',
            'description' => 'Order cancelled by admin',
            'reason' => $this->cancelReason,
            'severity' => 'medium',
            'status' => 'open'
        ]);

        // Send notification for order cancellation
        $notificationService = app(NotificationService::class);
        $notificationService->notifyOrderProgress($order, 'Cancelled', 'Order has been cancelled by admin', [
            'old_status' => $oldStatus,
            'cancelled_by' => auth()->user()->name,
            'cancellation_reason' => $this->cancelReason,
            'cancelled_at' => now()->toISOString()
        ]);

        $this->showCancelModal = false;
        $this->reset(['selectedOrderId', 'cancelReason']);

        $this->dispatch('toastr', data: [
            'type' => 'success',
            'message' => 'Order has been cancelled successfully'
        ]);

        ProcessOrder::dispatch($order, 'Cancelled', 'Order has been cancelled by admin');
    }

    public function closeCancelModal()
    {
        $this->showCancelModal = false;
        $this->reset(['selectedOrderId', 'cancelReason']);
    }

    public function assignCourier()
    {
        $this->validate();

        $order = Order::findOrFail($this->selectedOrderId);

        $order->update([
            'courier' => $this->courier,
            'courier_admin_id' => $this->courier_admin_id,
            'order_status' => 'To Deliver',
            'to_deliver_at' => now(), // ✅ Add this timestamp update
        ]);

        $this->dispatch('toastr', data: [
            'type' => 'success',
            'message' => 'Courier assigned and order marked as To Deliver.'
        ]);

        $this->reset(['courier', 'courier_admin_id', 'selectedOrderId']);
        $this->dispatch('closeModal');
    }



    #[On('openCourierModal')]
    public function openCourierModal($orderId)
    {
        $this->selectedOrderId = $orderId;
        $this->dispatch('openCourierModal', $orderId);
    }

    public function closeModal()
    {
        $this->reset(['courier', 'courier_admin_id', 'selectedOrderId']);
        $this->dispatch('closeModal');
    }

    public function render()
    {
        return view('livewire.admin.orders.index', $this->orderDetails());
    }
}
