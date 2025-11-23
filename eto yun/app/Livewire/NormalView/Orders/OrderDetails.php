<?php

namespace App\Livewire\NormalView\Orders;

use App\Models\Order;
use Livewire\Component;

class OrderDetails extends Component
{
    public $orderId;
    public $order;

    public function mount($id)
    {
        $this->orderId = $id;
        $this->loadOrder();
    }

    public function loadOrder()
    {
        $this->order = Order::with('product')->find($this->orderId);
    }

    public function render()
    {
        $this->loadOrder(); // keep it updated
        return view('livewire.normal-view.orders.details', [
            'order' => $this->order,
        ]);
    }
}
