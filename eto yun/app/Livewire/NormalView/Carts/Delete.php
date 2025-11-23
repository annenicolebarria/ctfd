<?php

namespace App\Livewire\NormalView\Carts;

use App\Models\Cart;
use Livewire\Component;
use Livewire\Attributes\On;

class Delete extends Component
{
    public $cartItemToRemove = null;
    public $itemRemove = null;

    #[On('remove')]
    public function remove($itemId)
    {
        $this->cartItemToRemove = Cart::find($itemId);
        $this->itemRemove = $itemId;
    }

    public function removeItemToCart()
    {
        $product = Cart::where('id', $this->itemRemove)->first();

        if ($product) {
            $product->delete();

            $this->dispatch('toastr', data: ['type' => 'success', 'message' => 'Removed from cart successfully']);
            $this->dispatch('addTocartRefresh');
            $this->dispatch('closeModal');
        }
    }

    #[On('closedModal')]
    public function closedModal()
    {
        $this->cartItemToRemove = null;
        $this->itemRemove = null;
    }

    public function render()
    {
        return view('livewire.normal-view.carts.delete');
    }
}
