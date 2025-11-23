<?php

namespace App\Livewire\Admin\Orders;

use Livewire\Component;
use Livewire\Attributes\Title;

class Couriers extends Component
{
    public $orderId;
    public $couriers = [];

    public function mount($order)
    {
        $this->orderId = $order;
        // For demo, use static data. Replace with Courier::all() if you have a model.
        $this->couriers = [
            [
                'name' => 'LBC Express',
                'email' => 'contact@lbcexpress.com',
                'phone' => '0917-123-4567',
                'point_of_contact' => 'Juan Dela Cruz',
            ],
            [
                'name' => 'J&T Express',
                'email' => 'support@jtexpress.ph',
                'phone' => '0918-234-5678',
                'point_of_contact' => 'Maria Santos',
            ],
            [
                'name' => 'Grab Express',
                'email' => 'help@grab.com',
                'phone' => '0920-345-6789',
                'point_of_contact' => 'Jose Rizal',
            ],
        ];
    }

    public function selectCourier($courierName)
    {
        // Find the courier admin user by courier_name
        $courierAdmin = \App\Models\User::where('courier_name', $courierName)->first();

        \App\Models\Order::where('id', $this->orderId)->update([
            'courier' => $courierName,
            'courier_admin_id' => $courierAdmin ? $courierAdmin->id : null,
            'order_status' => 'To Deliver'
        ]);

        return redirect()->route('admin.orders');
    }

    public function render()
    {
        return view('livewire.admin.orders.couriers');
    }
}
