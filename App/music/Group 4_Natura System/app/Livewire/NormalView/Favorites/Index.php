<?php

namespace App\Livewire\NormalView\Favorites;

use App\Models\Cart;
use App\Models\Favorite;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

class Index extends Component
{
    #[Title('My Favorites')]

    public $productToBeCart;
    public $productView;
    public $orderToBuy;
    public $quantity = 1;
    public $user_location;
    public $order_quantity = 1;
    public $order_payment_method;
    public $orderPlaceOrder;
    public $loadMore = 20;
    public $loadMorePlus = 20;
    public $tooth_type;
    public $tooth_shade;
    public $jaw_side;
    public $tooth_size;
    public $additional_notes;

    public function loadMorePages()
    {
        $this->loadMore += $this->loadMorePlus;
    }

    #[On('isRefresh')]
    public function displayAllFavorites()
    {
        $allFavorites = Favorite::with(['product.product_category'])->where(['user_id' => auth()->user()->id, 'status' => true])->latest()->take($this->loadMore)->get();
        $allFavoritesData = Favorite::with(['product.product_category'])->where(['user_id' => auth()->user()->id, 'status' => true])->count();

        return compact('allFavorites', 'allFavoritesData');
    }

    public function notAvailable()
    {
        $this->dispatch('toastr', data: [
            'type'      =>      'error',
            'message'   =>      'This product is not available.'
        ]);
        return;
    }

    public function outOfStock()
    {
        $this->dispatch('toastr', data: [
            'type'      =>      'error',
            'message'   =>      'This product is out of stock.'
        ]);
        return;
    }

    public function removeToFavorite($id)
    {
        Favorite::findOrFail($id)->delete();

        $this->dispatch('toastr', data: [
            'type'      =>      'success',
            'message'   =>      'Removed from favorites.'
        ]);
        $this->dispatch('isRefresh');
        return;
    }

    public function view($id)
    {
        $this->productView = Product::find($id);
    }

    public function addToCart($id)
    {
        $this->productToBeCart = Product::find($id);
    }
    public function addToCartNow()
    {
        $this->validate([
            'quantity' => 'required|numeric|min:1',
        ]);

        $cart = Cart::where('user_id', auth()->id())
            ->where('product_id', $this->productToBeCart->id)
            ->first();

        if ($cart) {
            $cart->update([
                'quantity' => $cart->quantity + $this->quantity,
            ]);
        } else {
            Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $this->productToBeCart->id,
                'quantity' => $this->quantity,
            ]);
        }

        $this->dispatch('toastr', data: [
            'type'      =>      'success',
            'message'   =>      'Product added to cart successfully.'
        ]);
        $this->dispatch('closeModal');
        $this->reset();

        // alert()->success('Success', 'Product added to cart successfully.');

        // return $this->redirect('/favorites', navigate: true);
        return;
    }

    #[On('closedModal')]
    public function closedModal()
    {
        $this->productView = null;
    }

    public function toBuyNow($productId)
    {
        try {
            // Verify product exists and load data
            $product = Product::findOrFail($productId);
            
            // Dispatch event to open modal with product data
            $this->dispatch('openBuyNowModal', [
                'productId' => $productId,
                'productData' => [
                    'id' => $product->id,
                    'name' => $product->product_name,
                    'price' => $product->product_price,
                    'stock' => $product->product_stock,
                    'status' => $product->product_status,
                    'image' => $product->product_image
                ]
            ]);
            
            // Also dispatch to specific component
            $this->dispatch('openBuyNowModal', [
                'productId' => $productId,
                'productData' => [
                    'id' => $product->id,
                    'name' => $product->product_name,
                    'price' => $product->product_price,
                    'stock' => $product->product_stock,
                    'status' => $product->product_status,
                    'image' => $product->product_image
                ]
            ])->to('normal-view.orders.buy-now');
            
        } catch (\Exception $e) {
            \Log::error('Error in toBuyNow: ' . $e->getMessage());
            $this->dispatch('toastr', data: [
                'type' => 'error',
                'message' => 'Error loading product details. Please try again.'
            ]);
        }
    }

    public function orderPlaceOrderItem()
    {

        $product = Product::find($this->orderPlaceOrder);

        $this->validate([
            'order_payment_method'  =>      'required',
            'user_location'         =>      'required|max:255',
            'order_quantity'        =>      ['required', 'numeric', 'min:1'],
        ]);

        $productQuantity = $product->product_stock;
        $productStatus = $product->product_status;

        if ($productStatus == 'Available' && $productQuantity >= $this->order_quantity) {
            $existingOrder = Order::where([
                ['user_id', auth()->id()],
                ['product_id', $product->id],
                ['order_status', 'Pending']
            ])->first();

            if ($existingOrder) {
                $user = User::where('id', auth()->user()->id);

                $user->update([
                    'user_location' => $this->user_location
                ]);
                $existingOrder->created_at = now();
                $existingOrder->order_quantity += $this->order_quantity;
                $existingOrder->order_total_amount += $this->order_quantity * $product->product_price;
                $existingOrder->save();
            } else {
                $transactionCode = 'AJM-' . Str::random(10);

                $order = new Order();
                $order->user_id = auth()->id();
                $order->product_id = $product->id;
                $order->order_quantity = $this->order_quantity;
                $order->order_price = $product->product_price;
                $order->order_total_amount = $this->order_quantity * $product->product_price;
                $order->order_payment_method = $this->order_payment_method;
                $order->order_status = 'Pending';
                $order->transaction_code = $transactionCode;
                $order->tooth_type = $this->tooth_type;
                $order->tooth_shade = $this->tooth_shade;
                $order->jaw_side = $this->jaw_side;
                $order->tooth_size = $this->tooth_size;
                $order->additional_notes = $this->additional_notes;
                $order->save();

                $user = User::where('id', auth()->user()->id);

                $user->update([
                    'user_location' => $this->user_location
                ]);
            }

            $product->product_stock -= $this->order_quantity;
            $product->product_sold += $this->order_quantity;
            $product->save();


            if ($existingOrder) {
                $this->dispatch('alert', alerts: [
                    'title'         =>          'Success',
                    'type'          =>          'success',
                    'message'       =>          "The product is added/changed to your existing order.<br><br><a class='btn btn-primary' wire:navigate href='/orders'>Go to Orders</a>"
                ]);
                $this->dispatch('closeModal');
                return;
            } else {
                $transactionCode = "\"{$order->transaction_code}\"";
                $this->dispatch('alert', alerts: [
                    'title'         =>          'Success',
                    'type'          =>          'success',
                    'message'       =>          "The product ordered successfully. Your transaction code is {$transactionCode} <br><br><a class='btn btn-primary' wire:navigate href='/orders'>Go to Orders</a>"
                ]);
                $this->dispatch('closeModal');
                return;
            }
        } else {

            if ($productStatus == 'Not Available') {
                // alert()->error('Sorry', 'The product is Not Available');

                // return $this->redirect('/favorites', navigate: true);

                $this->dispatch('toastr', data: [
                    'type'      =>      'error',
                    'message'   =>      'The product is Not Available'
                ]);
                return;
            } elseif ($product->product_stock == 0) {
                // alert()->error('Sorry', 'The product is out of stock');

                // return $this->redirect('/favorites', navigate: true);
                $this->dispatch('toastr', data: [
                    'type'      =>      'warning',
                    'message'   =>      'The product is out of stock'
                ]);
                return;
            } else {
                // alert()->error('Sorry', 'The product stock is insufficient please reduce your cart quantity');

                // return $this->redirect('/favorites', navigate: true);
                $this->dispatch('toastr', data: [
                    'type'      =>      'info',
                    'message'   =>      'The product stock is insufficient please reduce your cart quantity'
                ]);
                return;
            }
        }
    }

    public function render()
    {
        return view('livewire.normal-view.favorites.index', $this->displayAllFavorites());
    }
}
