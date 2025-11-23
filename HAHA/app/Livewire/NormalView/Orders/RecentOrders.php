<?php

namespace App\Livewire\NormalView\Orders;

use App\Models\Order;
use Livewire\Component;

class RecentOrders extends Component
{
    public $orders;
    public $grandTotal;
    public $returnReason;
    public $selectedOrderId;
    public $showReturnModal = false;

    public function mount()
    {
        // ✅ Show all except "Complete" and "Cancelled"
        $this->orders = Order::where('user_id', auth()->id())
            ->whereNotIn('order_status', ['Complete', 'Cancelled'])
            ->with('product')
            ->get();

        // ✅ Compute total for visible orders
        $this->grandTotal = $this->orders->sum('order_total_amount');
    }

    public function requestReturn($orderId)
    {
        $this->selectedOrderId = $orderId;
        $this->dispatch('showReturnModal');
    }

    public function render()
    {
        return view('livewire.normal-view.orders.recent-orders');
    }
}
