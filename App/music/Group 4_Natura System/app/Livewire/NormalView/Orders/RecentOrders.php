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
        $this->orders = Order::where('user_id', auth()->id())->with('product')->get();
        $this->orders = Order::where('order_status', 'Paid')->where('user_id', auth()->id())->get();
        $this->grandTotal = Order::where('user_id', auth()->id())
            ->whereNotIn('order_status', ['Pending'])
            ->sum('order_total_amount');
    }

    public function requestReturn($orderId)
    {
        $this->selectedOrderId = $orderId;
        $this->dispatch('showReturnModal');
    }

    public function submitReturnRequest()
    {
        $this->validate([
            'returnReason' => 'required|min:10|max:500'
        ]);

        $order = Order::find($this->selectedOrderId);
        
        if ($order && $order->user_id === auth()->id()) {
            $order->update([
                'return_status' => 'Pending',
                'return_reason' => $this->returnReason,
                'return_requested_at' => now()
            ]);

            $this->dispatch('toastr', data: [
                'type' => 'success',
                'message' => 'Return request submitted successfully'
            ]);

            $this->reset(['returnReason', 'selectedOrderId']);
            $this->dispatch('hideReturnModal');
            $this->mount();
        }
    }

    public function render()
    {
        return view('livewire.normal-view.orders.recent-orders');
    }
}
