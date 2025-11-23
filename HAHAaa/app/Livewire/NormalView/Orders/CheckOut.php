<?php

namespace App\Livewire\NormalView\Orders;

use App\Models\Cart;
use Livewire\Component;
use Livewire\Attributes\On;

class CheckOut extends Component
{
    public $cartItemToCheckOut = null;
    public $user_location = "";
    public $order_payment_method = 'Cash on Delivery';

    #[On('checkOut')]
    public function checkOut($itemId)
    {
        $this->cartItemToCheckOut = Cart::find($itemId);
        if ($this->cartItemToCheckOut) {
            $this->user_location = $this->cartItemToCheckOut->user->user_location;
        }
        $this->order_payment_method = 'Cash on Delivery'; // Reset to default
    }

    public function placeOrder()
    {
        try {
            if (!$this->cartItemToCheckOut) {
                $this->dispatch('alert', alerts: [
                    'title' => 'Error',
                    'type' => 'error',
                    'message' => 'No item selected for checkout.'
                ]);
                return;
            }

            $cart = $this->cartItemToCheckOut;
            $user = $cart->user;

            // ✅ Create new order record
            $order = \App\Models\Order::create([
                'user_id' => $user->id,
                'product_id' => $cart->product_id,
                'quantity' => $cart->quantity,
                'order_status' => 'Pending',
                'payment_method' => $this->order_payment_method,
                'total_amount' => $cart->product->price * $cart->quantity,
                'transaction_code' => 'ORD-' . strtoupper(uniqid()),
            ]);

            // ✅ Remove from cart
            $cart->delete();

            // ✅ Send New Order notification to Admin
            $notify = app(\App\Services\NotificationService::class);
            $notify->notifyProductSalesActivity('new_order', [
                'order_code' => $order->transaction_code ?? null,
                'customer_name' => $user->name ?? 'Unknown',
                'product_name' => $cart->product->product_name ?? 'Unknown Product',
            ]);

            // ✅ Feedback for user
            $this->dispatch('toastr', data: [
                'type' => 'success',
                'message' => 'Your order has been placed successfully!',
            ]);

            // ✅ Close modal
            $this->dispatch('closeModal');
            $this->dispatch('refreshCart');

        } catch (\Exception $e) {
            \Log::error('Checkout failed: ' . $e->getMessage());
            $this->dispatch('toastr', data: [
                'type' => 'error',
                'message' => 'Something went wrong while placing your order.',
            ]);
        }
    }


    public function render()
    {
        return view('livewire.normal-view.orders.check-out');
    }
}
