<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\OrderNotification;
use App\Models\Order;

class OrderNotificationSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Get some existing orders
        $orders = Order::with('user', 'product')->take(10)->get();
        
        if ($orders->isEmpty()) {
            $this->command->info('No orders found. Please create some orders first.');
            return;
        }
        
        $notifications = [
            [
                'type' => 'order_update',
                'title' => 'Order Status Updated',
                'message' => 'Your order has been processed and is now being prepared for delivery.',
            ],
            [
                'type' => 'completion',
                'title' => 'Order Completed',
                'message' => 'Congratulations! Your order has been successfully completed and payment received.',
            ],
            [
                'type' => 'payment',
                'title' => 'Payment Received',
                'message' => 'Payment for your order has been successfully processed.',
            ],
            [
                'type' => 'delivery',
                'title' => 'Order Delivered',
                'message' => 'Your order has been delivered to your specified address.',
            ],
            [
                'type' => 'order_update',
                'title' => 'Order Processing',
                'message' => 'Your order is currently being processed by our team.',
            ],
        ];
        
        foreach ($orders as $index => $order) {
            // Create 2-3 notifications per order
            $notificationCount = rand(2, 3);
            
            for ($i = 0; $i < $notificationCount; $i++) {
                $notificationData = $notifications[array_rand($notifications)];
                
                OrderNotification::create([
                    'order_id' => $order->id,
                    'type' => $notificationData['type'],
                    'title' => $notificationData['title'],
                    'message' => $notificationData['message'] . " Order #{$order->transaction_code}",
                    'is_read' => rand(0, 1) == 1, // Random read/unread
                    'read_at' => rand(0, 1) == 1 ? now()->subDays(rand(1, 7)) : null,
                    'metadata' => [
                        'order_status' => $order->order_status,
                        'customer_name' => $order->user->name,
                        'product_name' => $order->product->product_name,
                    ],
                    'created_at' => now()->subDays(rand(1, 30)),
                ]);
            }
        }
        
        $this->command->info('Order notifications seeded successfully!');
    }
}