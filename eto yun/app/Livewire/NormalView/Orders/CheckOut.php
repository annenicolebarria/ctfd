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
        // This method can be implemented if needed for checkout functionality
        // For now, we'll just close the modal
        $this->dispatch('closeModal');
    }

    #[On('closedModal')]
    public function closedModal()
    {
        $this->cartItemToCheckOut = null;
        $this->user_location = "";
        $this->order_payment_method = 'Cash on Delivery';
    }

    public function render()
    {
        return view('livewire.normal-view.orders.check-out');
    }
}
