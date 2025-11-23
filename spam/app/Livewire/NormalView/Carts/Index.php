<?php

namespace App\Livewire\NormalView\Carts;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Component;

class Index extends Component
{
    #[Title('My Carts')]
    public $cartItemToRemove;
    public $cartItemToCheckOut;
    public $user_location;
    public $itemPlaceOrder;
    public $itemRemove;
    public $order_payment_method = 'Cash on Delivery';
    public $selectedCartItems = [];
    // Tooth order fields
    public $tooth_type;
    public $tooth_shade;
    public $jaw_side;
    public $tooth_size;
    public $additional_notes;
    public $cartToothDetails = [];

    public function carts()
    {
        $cartItems = Cart::where('user_id', auth()->id())->with('product')->get();
        return compact('cartItems');
    }

    public function updateCartItem($itemId)
    {

        $cart = Cart::find($itemId);

        if ($cart && $cart->user_id === auth()->id()) {
            $cart->update([
                'quantity' => $cart->quantity + 1,
            ]);
        }
        $this->dispatch('toastr', data: [
            'type'      =>      'success',
            'message'   =>      'Quantity updated'
        ]);
        // alert()->toast('Updated cart quantity successfully', 'success');

        // return $this->redirect('/products', navigate: true);
        return;
    }

    public function decreaseQuantity($itemId)
    {
        $cart = Cart::where('user_id', auth()->id())
            ->where('id', $itemId)
            ->first();

        if ($cart) {
            $updatedQuantity = $cart->quantity - 1;

            if ($updatedQuantity > 0) {
                $cart->update([
                    'quantity' => $updatedQuantity,
                ]);

                // alert()->toast('Updated cart quantity successfully', 'success');
                // return $this->redirect('/products', navigate: true);
                $this->dispatch('toastr', data: [
                    'type'      =>      'success',
                    'message'   =>      'Quantity updated'
                ]);
                return;
            } else {
                $cart->delete();
                $this->dispatch('toastr', data: [
                    'type'      =>      'success',
                    'message'   =>      'Cart item deleted'
                ]);
                $this->dispatch('addTocartRefresh');

                $this->reset();
                return;
            }
        }
    }

    public function checkOut($itemId)
    {
        $this->cartItemToCheckOut = Cart::find($itemId);
        $this->user_location = $this->cartItemToCheckOut->user->user_location;
        $this->itemPlaceOrder = $itemId;
        // Initialize tooth details for this cart item from cart values
        $this->cartToothDetails[$itemId] = [
            'tooth_type' => $this->cartItemToCheckOut->tooth_type ?? '',
            'tooth_shade' => $this->cartItemToCheckOut->tooth_shade ?? '',
            'jaw_side' => $this->cartItemToCheckOut->jaw_side ?? '',
            'tooth_size' => $this->cartItemToCheckOut->tooth_size ?? '',
            'additional_notes' => $this->cartItemToCheckOut->additional_notes ?? '',
        ];
    }

    public function remove($itemId)
    {
        $this->cartItemToRemove = Cart::find($itemId);

        $this->itemRemove = $itemId;
    }

    public function removeItemToCart()
    {
        $product = Cart::where('id', $this->itemRemove)->first();

        $product->delete();

        $this->dispatch('toastr', data: [
            'type'      =>      'success',
            'message'   =>      'Removed from cart successfully'
        ]);
        $this->dispatch('closeModal');
        $this->dispatch('addTocartRefresh');
        $this->reset();
        return;
    }

    public function toggleSelectCartItem($itemId)
    {
        if (($key = array_search($itemId, $this->selectedCartItems)) !== false) {
            unset($this->selectedCartItems[$key]);
        } else {
            $this->selectedCartItems[] = $itemId;
        }
    }

    public function selectAllCartItems()
    {
        $this->selectedCartItems = Cart::where('user_id', auth()->id())->pluck('id')->toArray();
    }

    public function deselectAllCartItems()
    {
        $this->selectedCartItems = [];
    }

    public function placeOrder()
    {
        $this->validate([
            'order_payment_method'  =>      'required',
            'user_location'         =>      'required|max:255',
        ]);

        $cartItems = Cart::whereIn('id', $this->selectedCartItems)->with('product')->get();
        if ($cartItems->isEmpty()) {
            $this->dispatch('toastr', data: [
                'type'      =>      'error',
                'message'   =>      'No items selected for checkout.'
            ]);
            return;
        }

        $transactionCode = 'AJM-' . Str::random(10);
        $grandTotal = 0;
        foreach ($cartItems as $cartItem) {
            $product = $cartItem->product;
            if ($cartItem->quantity > $product->product_stock || $product->product_status !== 'Available') {
                $this->dispatch('toastr', data: [
                    'type'      =>      'error',
                    'message'   =>      "Product {$product->product_name} is not available or out of stock."
                ]);
                return;
            }
            $grandTotal += $cartItem->quantity * $product->product_price;
        }

        foreach ($cartItems as $cartItem) {
            $product = $cartItem->product;
            
            // Ensure cartToothDetails is initialized for this cart item
            if (!isset($this->cartToothDetails[$cartItem->id])) {
                $this->cartToothDetails[$cartItem->id] = [];
            }
            
            // Ensure all required keys exist with proper fallbacks
            $this->cartToothDetails[$cartItem->id] = array_merge([
                'tooth_type' => '',
                'tooth_shade' => '',
                'jaw_side' => '',
                'tooth_size' => '',
                'additional_notes' => '',
            ], $this->cartToothDetails[$cartItem->id], [
                'tooth_type' => $cartItem->tooth_type ?? $this->cartToothDetails[$cartItem->id]['tooth_type'] ?? '',
                'tooth_shade' => $cartItem->tooth_shade ?? $this->cartToothDetails[$cartItem->id]['tooth_shade'] ?? '',
                'jaw_side' => $cartItem->jaw_side ?? $this->cartToothDetails[$cartItem->id]['jaw_side'] ?? '',
                'tooth_size' => $cartItem->tooth_size ?? $this->cartToothDetails[$cartItem->id]['tooth_size'] ?? '',
                'additional_notes' => $cartItem->additional_notes ?? $this->cartToothDetails[$cartItem->id]['additional_notes'] ?? '',
            ]);
            
            $details = $this->cartToothDetails[$cartItem->id];
            
            // Double-check that all required keys exist
            if (!isset($details['additional_notes'])) {
                $details['additional_notes'] = '';
                $this->cartToothDetails[$cartItem->id]['additional_notes'] = '';
            }
            
            // Debug logging
            \Log::info('Processing cart item for checkout:', [
                'cart_item_id' => $cartItem->id,
                'product_id' => $product->id,
                'cart_item_data' => [
                    'tooth_type' => $cartItem->tooth_type,
                    'tooth_shade' => $cartItem->tooth_shade,
                    'jaw_side' => $cartItem->jaw_side,
                    'tooth_size' => $cartItem->tooth_size,
                    'additional_notes' => $cartItem->additional_notes,
                ],
                'details' => $details,
                'has_additional_notes' => isset($details['additional_notes']),
                'additional_notes_value' => $details['additional_notes'] ?? 'NOT_SET'
            ]);
            try {
                $this->validate([
                    "cartToothDetails.{$cartItem->id}.tooth_type" => ['required', 'string', 'min:1', 'not_regex:/^\s*$/'],
                    "cartToothDetails.{$cartItem->id}.tooth_shade" => ['required', 'string', 'min:1', 'not_regex:/^\s*$/'],
                    "cartToothDetails.{$cartItem->id}.jaw_side" => ['required', 'string', 'min:1', 'not_regex:/^\s*$/'],
                ]);
                
                $existingOrder = Order::where([
                    ['user_id', auth()->id()],
                    ['product_id', $product->id],
                    ['order_status', 'Pending']
                ])->first();

                if ($existingOrder) {
                    $existingOrder->update([
                        'created_at' => now(),
                        'order_quantity' => $existingOrder->order_quantity + $cartItem->quantity,
                        'order_total_amount' => ($existingOrder->order_quantity + $cartItem->quantity) * $product->product_price,
                        'tooth_type' => $details['tooth_type'] ?? '',
                        'tooth_shade' => $details['tooth_shade'] ?? '',
                        'jaw_side' => $details['jaw_side'] ?? '',
                        'tooth_size' => $details['tooth_size'] ?? '',
                        'additional_notes' => $this->getSafeAdditionalNotes($details),
                    ]);
                } else {
                    Order::create([
                        'user_id' => auth()->id(),
                        'product_id' => $product->id,
                        'order_quantity' => $cartItem->quantity,
                        'order_price' => $product->product_price,
                        'order_total_amount' => $cartItem->quantity * $product->product_price,
                        'order_payment_method' => $this->order_payment_method,
                        'order_status' => 'Pending',
                        'transaction_code' => $transactionCode,
                        'tooth_type' => $details['tooth_type'] ?? '',
                        'tooth_shade' => $details['tooth_shade'] ?? '',
                        'jaw_side' => $details['jaw_side'] ?? '',
                        'tooth_size' => $details['tooth_size'] ?? '',
                        'additional_notes' => $this->getSafeAdditionalNotes($details),
                    ]);
                }
            } catch (\Exception $e) {
                \Log::error('Error processing cart item during checkout:', [
                    'cart_item_id' => $cartItem->id,
                    'product_id' => $product->id,
                    'error' => $e->getMessage(),
                    'details' => $details
                ]);
                
                $this->dispatch('toastr', data: [
                    'type' => 'error',
                    'message' => 'Error processing item: ' . $e->getMessage()
                ]);
                return;
            }

            $product->update([
                'product_stock' => $product->product_stock - $cartItem->quantity,
                'product_sold' => $product->product_sold + $cartItem->quantity
            ]);
            $cartItem->delete();
        }

        auth()->user()->update([
            'user_location' => $this->user_location
        ]);

        $this->dispatch('addTocartRefresh');
        $this->dispatch('alert', alerts: [
            'title'         =>          'Success',
            'type'          =>          'success',
            'message'       =>          "All selected products checked out successfully. Transaction code: {$transactionCode} <br><br><a class='btn btn-primary' wire:navigate href='/orders'>Go to Orders</a>"
        ]);
        $this->deselectAllCartItems();
        $this->dispatch('closeModal');
        return;
    }

    private function getSafeAdditionalNotes($details)
    {
        return $details['additional_notes'] ?? '';
    }

    public function render()
    {
        return view('livewire.normal-view.carts.index', $this->carts());
    }
}
