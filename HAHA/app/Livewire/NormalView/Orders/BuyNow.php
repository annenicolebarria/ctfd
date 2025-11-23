<?php

namespace App\Livewire\NormalView\Orders;

use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\Attributes\On;

class BuyNow extends Component
{
    public $orderToBuy;
    public $orderPlaceOrder;
    public $order_quantity = null;
    public $order_payment_method;
    public $user_location;
    // Tooth order fields
    public $tooth_type;
    public $tooth_shade;
    public $jaw_side;
    public $tooth_size;
    public $additional_notes;

    public function mount()
    {
        if (auth()->check()) {
            $this->user_location = auth()->user()->user_location;
        }
        $this->resetInputs();
    }

    public function resetComponent()
    {
        $this->orderToBuy = null;
        $this->orderPlaceOrder = null;
        $this->resetInputs();
        $this->resetValidation();
    }

    #[On('livewire:navigated')]
    public function onNavigated()
    {
        // Reset modal state when navigating between pages
        $this->orderToBuy = null;
        $this->orderPlaceOrder = null;
        $this->resetInputs();
    }



    #[On('openBuyNowModal')]
    public function openBuyNowModal($data)
    {
        \Log::info('=== BUY NOW MODAL EVENT RECEIVED ===');
        \Log::info('Event data received: ' . json_encode($data));

        $productId = $data['productId'] ?? null;
        $productData = $data['productData'] ?? null;

        if ($productId && $productData) {
            // Create product object from pre-loaded data
            $this->orderToBuy = new \App\Models\Product();
            $this->orderToBuy->id = $productData['id'];
            $this->orderToBuy->product_name = $productData['name'];
            $this->orderToBuy->product_price = $productData['price'];
            $this->orderToBuy->product_stock = $productData['stock'];
            $this->orderToBuy->product_status = $productData['status'];
            $this->orderToBuy->product_image = $productData['image'];
            $this->orderPlaceOrder = $productId;
            $this->order_quantity = 1;
            $this->order_payment_method = '';

            // Set user location if available
            if (auth()->check()) {
                $this->user_location = auth()->user()->user_location;
            }

            // Reset form fields
            $this->tooth_type = '';
            $this->tooth_shade = '';
            $this->jaw_side = '';
            $this->tooth_size = '';
            $this->additional_notes = '';
        }
    }

    public function toBuyNow($productId)
    {
        try {
            // Completely reset the component first
            $this->resetComponent();

            // Load fresh product data from database
            $this->orderToBuy = Product::findOrFail($productId);
            $this->orderPlaceOrder = $productId;
            $this->order_quantity = 1; // Set default quantity to 1
            $this->order_payment_method = ''; // Leave payment method empty for user selection

            // Set user location if available
            if (auth()->check()) {
                $this->user_location = auth()->user()->user_location;
            }

        } catch (\Exception $e) {
            \Log::error('Error in toBuyNow: ' . $e->getMessage());
            $this->dispatch('alert', alerts: [
                'type' => 'error',
                'title' => 'Error',
                'message' => 'Error loading product details. Please try again.'
            ]);
        }
    }


    #[On('increment-quantity')]
    public function incrementQuantity()
    {
        if ($this->orderToBuy && $this->order_quantity < $this->orderToBuy->product_stock) {
            $this->order_quantity++;
        }
    }

    #[On('decrement-quantity')]
    public function decrementQuantity()
    {
        if ($this->order_quantity > 1) {
            $this->order_quantity--;
        }
    }

    public function placeOrder()
    {
        $this->validate([
            'order_quantity' => ['required', 'numeric', 'min:1', 'max:999'],
            'tooth_type' => ['required', 'string', 'min:1', 'not_regex:/^\s*$/'],
            'tooth_shade' => ['required', 'string', 'min:1', 'not_regex:/^\s*$/'],
            'jaw_side' => ['required', 'string', 'min:1', 'not_regex:/^\s*$/'],
            'order_payment_method' => 'required',
            'user_location' => 'required|max:255',
        ]);

        $product = Product::find($this->orderPlaceOrder);

        // Ensure product exists and has valid stock
        if (!$product || is_null($product->product_stock) || $product->product_stock === '') {
            $this->addError('order_quantity', 'Product information is not available.');
            return;
        }

        $productQuantity = (int) $product->product_stock;
        $productStatus = $product->product_status;

        if ($productStatus == 'Available' && $productQuantity >= $this->order_quantity) {
            $existingOrder = Order::where([
                ['user_id', auth()->id()],
                ['product_id', $product->id],
                ['order_status', 'Pending']
            ])->first();

            if ($existingOrder) {
                // Update existing order
                $existingOrder->update([
                    'created_at' => now(),
                    'order_quantity' => $existingOrder->order_quantity + $this->order_quantity,
                    'order_total_amount' => ($existingOrder->order_quantity + $this->order_quantity) * $product->product_price,
                    'tooth_type' => $this->tooth_type,
                    'tooth_shade' => $this->tooth_shade,
                    'jaw_side' => $this->jaw_side,
                    'tooth_size' => $this->tooth_size,
                    'additional_notes' => $this->additional_notes,
                ]);

                auth()->user()->update([
                    'user_location' => $this->user_location
                ]);

                $this->dispatch('alert', alerts: [
                    'type' => 'success',
                    'title' => 'Ordered',
                    'message' => 'The product is added/changed to your existing order.' . '<br><br><a class="btn btn-primary" wire:navigate href="/orders">Go to Orders</a>'
                ]);
            } else {
                // Create new order
                $transactionCode = 'AJM-' . Str::random(10);
                $order = Order::create([
                    'user_id' => auth()->id(),
                    'product_id' => $product->id,
                    'order_quantity' => $this->order_quantity,
                    'order_price' => $product->product_price,
                    'order_total_amount' => $this->order_quantity * $product->product_price,
                    'order_payment_method' => $this->order_payment_method,
                    'order_status' => 'Pending',
                    'transaction_code' => $transactionCode,
                    'tooth_type' => $this->tooth_type,
                    'tooth_shade' => $this->tooth_shade,
                    'jaw_side' => $this->jaw_side,
                    'tooth_size' => $this->tooth_size,
                    'additional_notes' => $this->additional_notes,
                ]);

                auth()->user()->update([
                    'user_location' => $this->user_location
                ]);

                $this->dispatch('alert', alerts: [
                    'type' => 'success',
                    'title' => 'Ordered',
                    'message' => 'The product ordered successfully. Your transaction code is "' . $order->transaction_code . '"' . '<br><br><a class="btn btn-primary" wire:navigate href="/orders">Go to Orders</a>'
                ]);
            }

            $product->update([
                'product_stock' => $product->product_stock - $this->order_quantity,
                'product_sold' => $product->product_sold + $this->order_quantity
            ]);

            $this->dispatch('closeModal');
            // ✅ Notify Admin: Customer Repurchase
            try {
                $notify = app(\App\Services\NotificationService::class);
                $notify->notifyProductSalesActivity('repurchase', [
                    'customer_name' => auth()->user()->name ?? 'Unknown',
                    'product_name' => $product->product_name ?? 'Unknown Product',
                    'order_code' => $transactionCode ?? null,
                ]);
            } catch (\Exception $e) {
                \Log::error('Failed to send repurchase notification: ' . $e->getMessage());
            }

            return;
        }

        $this->addError('order_quantity', 'The product stock is insufficient or not available.');
    }

    #[On('resetInputs')]
    public function resetInputs()
    {
        $this->order_payment_method = '';
        $this->user_location = '';
        $this->tooth_type = '';
        $this->tooth_shade = '';
        $this->jaw_side = '';
        $this->tooth_size = '';
        $this->additional_notes = '';
        $this->order_quantity = 1;
        $this->resetValidation();
    }

    public function closeModal()
    {
        \Log::info('=== BUY NOW MODAL CLOSE REQUESTED ===');
        $this->resetComponent();
        $this->dispatch('closeSpecificModal', ['modalId' => 'toBuyNow']);
    }

    #[On('closedModal')]
    public function closedModal()
    {
        $this->resetComponent();
    }

    public function render()
    {
        return view('livewire.normal-view.orders.buy-now');
    }
}
