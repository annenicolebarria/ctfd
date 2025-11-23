<?php

namespace App\Events;

use App\Models\Order;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;

class OrderStatusUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $order;

    public function __construct(Order $order)
    {
        $this->order = $order->load('product');
    }

    public function broadcastOn()
    {
        // private channel for each user
        return new Channel('order.' . $this->order->user_id);
    }

    public function broadcastAs()
    {
        return 'order-status-updated';
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->order->id,
            'status' => $this->order->order_status,
            'delivered_at' => $this->order->delivered_at,
            'shipped_at' => $this->order->shipped_at,
            'in_transit_at' => $this->order->in_transit_at,
            'paid_at' => $this->order->paid_at,
        ];
    }
}
