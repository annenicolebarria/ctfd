<?php

namespace App\Livewire\NormalView\Products;

use App\Events\PlaceOrder;
use App\Models\Cart;
use App\Models\Favorite;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{

    #[Title("Products")]

    protected $paginationTheme = 'bootstrap';

    public $search;
    // public $perPage = 15;
    public $category_name = 'All';
    public $sort = 'low_to_high';
    public $product_rating = 'All';
    public $productView = null;
    public $selectedProductID, $productId, $product_name, $product_price;
    public $quantity = 1;
    public $product;
    public $cartItems;
    public $item, $updateCartItem;
    public $product_sold;
    public $order;
    public $loadMore = 20;
    public $loadMorePlus = 20;
    public $carts;
    public $tooth_type, $tooth_shade, $jaw_side, $tooth_size, $additional_notes;

    use WithPagination;

    public function updatedSearch($value)
    {
        $this->dispatch('searchData', search: $value);
    }

    public function searchProducts($searchTerm = null)
    {
        if ($searchTerm !== null) {
            $this->search = $searchTerm;
        }
        
        // Reset pagination when searching
        $this->resetPage();
        
        // The search will be handled automatically by the displayProducts method
        // which uses the search scope on the Product model
    }

    public function loadMorePage()
    {
        $this->loadMore += $this->loadMorePlus;
    }

    public function displayProducts()
    {
        $query = Product::with(['product_category', 'favorites'])->search($this->search);

        if ($this->category_name != 'All') {
            $query->whereHas('product_category', function ($q) {
                $q->where('category_name', $this->category_name);
            });
        }
        if ($this->sort === 'low_to_high') {
            $query->orderBy('product_price', 'asc');
        } else {
            $query->orderBy('product_price', 'desc');
        }

        if ($this->product_rating != 'All') {
            if ($this->product_rating == 1) {
                $query->whereBetween('product_rating', [1.0, 1.9]);
            } else
            if ($this->product_rating == 2) {
                $query->whereBetween('product_rating', [2.0, 2.9]);
            } else
            if ($this->product_rating == 3) {
                $query->whereBetween('product_rating', [3.0, 3.9]);
            } else if ($this->product_rating == 4) {
                $query->whereBetween('product_rating', [4.0, 4.9]);
            } else {
                $query->where('product_rating', $this->product_rating);
            }
        }

        $this->carts = Cart::with('product')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        $allDisplayProducts = Product::count();

        $products = $query->take($this->loadMore)->latest()->get();

        return compact('products', 'allDisplayProducts');
    }

    public function clearSearch()
    {
        $this->search = '';
        $this->resetPage();
    }

    // public function notAvailable()
    // {
    //     $this->dispatch('error', ['message' => 'This product is not available.']);
    // }

    // public function outOfStock()
    // {
    //     $this->dispatch('error', ['message' => 'This product is out of stock.']);
    // }

    public function addToFavorite($id)
    {
        $productFav = Product::findOrFail($id);

        $added = Favorite::where(['user_id' => auth()->user()->id, 'product_id' => $productFav->id, 'status' => true])->first();

        if ($added) {
            $added->delete();
            $this->dispatch('toastr', data: [
                'type'          =>          'success',
                'message'       =>          'Removed from favorites'
            ]);
            return;
        } else {
            Favorite::create([
                'user_id'           =>      auth()->user()->id,
                'product_id'        =>      $productFav->id,
                'status'            =>      true
            ]);

            $this->dispatch('toastr', data: [
                'type'      =>      'success',
                'message'   =>      'Added to favorites'
            ]);
            return;
        }
    }


    public function view($id)
    {
        $this->productView = Product::find($id);
    }

    #[On('closedModal')]
    #[On('closeModalCart')]
    public function closedModal()
    {
        $this->productView = null;
        $this->orderToBuy = null;
        $this->orderPlaceOrder = null;
        $this->productToBeCart = null;
        $this->user_location = "";
        
        // Reset form fields
        $this->resetInputs();
    }

    #[On('remove')]
    public function remove($itemId)
    {
        // This will trigger the delete modal
        $this->dispatch('remove', itemId: $itemId);
    }

    #[On('checkOut')]
    public function checkOut($itemId)
    {
        // This will trigger the checkout modal
        $this->dispatch('checkOut', itemId: $itemId);
    }

    public function checkoutSingleItem($itemId)
    {
        try {
            $cartItem = Cart::where('user_id', auth()->id())
                ->where('id', $itemId)
                ->with('product')
                ->first();

            if (!$cartItem) {
                $this->dispatch('toastr', data: [
                    'type' => 'error',
                    'message' => 'Cart item not found.'
                ]);
                return;
            }

            $product = $cartItem->product;
            
            // Check if product is available
            if ($cartItem->quantity > $product->product_stock || $product->product_status !== 'Available') {
                $this->dispatch('toastr', data: [
                    'type' => 'error',
                    'message' => "Product {$product->product_name} is not available or out of stock."
                ]);
                return;
            }

            // Create order
            $transactionCode = 'AJM-' . Str::random(10);
            $order = Order::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'order_quantity' => $cartItem->quantity,
                'order_price' => $product->product_price,
                'order_total_amount' => $cartItem->quantity * $product->product_price,
                'order_payment_method' => 'Cash on Delivery',
                'order_status' => 'Pending',
                'transaction_code' => $transactionCode,
                'tooth_type' => $cartItem->tooth_type ?? '',
                'tooth_shade' => $cartItem->tooth_shade ?? '',
                'jaw_side' => $cartItem->jaw_side ?? '',
                'tooth_size' => $cartItem->tooth_size ?? '',
                'additional_notes' => $cartItem->additional_notes ?? '',
            ]);

            // Update product stock
            $product->update([
                'product_stock' => $product->product_stock - $cartItem->quantity,
                'product_sold' => $product->product_sold + $cartItem->quantity
            ]);

            // Remove item from cart
            $cartItem->delete();

            // Send notification
            $notificationService = app(NotificationService::class);
            $notificationService->notifyOrderProgress($order, 'Pending', 'New order has been placed', [
                'placed_by' => auth()->user()->name,
                'placed_at' => now()->toISOString(),
                'product_name' => $product->product_name
            ]);

            // Refresh cart
            $this->dispatch('addTocartRefresh');

            // Show success message
            $this->dispatch('alert', alerts: [
                'type' => 'success',
                'title' => 'Order Placed Successfully',
                'message' => "Product checked out successfully! Transaction code: {$transactionCode} <br><br><a class='btn btn-primary' wire:navigate href='/orders'>Go to Orders</a>"
            ]);

        } catch (\Exception $e) {
            \Log::error('Error during single item checkout:', [
                'cart_item_id' => $itemId,
                'error' => $e->getMessage()
            ]);

            $this->dispatch('toastr', data: [
                'type' => 'error',
                'message' => 'Error processing checkout: ' . $e->getMessage()
            ]);
        }
    }

    public function mount()
    {
        // Reset all modal states when component mounts
        $this->resetModalStates();
        \Log::info('=== PRODUCTS INDEX COMPONENT MOUNTED ===');
        \Log::info('Current URL: ' . request()->url());
    }

    public function resetModalStates()
    {
        $this->productView = null;
        $this->orderToBuy = null;
        $this->orderPlaceOrder = null;
        $this->productToBeCart = null;
        $this->user_location = "";
        $this->resetInputs();
    }

    public function addToCart($id)
    {
        try {
            \Log::info('=== ADD TO CART METHOD CALLED IN PRODUCTS INDEX ===');
            \Log::info('Product ID: ' . $id);
            \Log::info('Component ID: ' . $this->getId());
            \Log::info('Component name: ' . $this->getName());
            
            // Verify product exists and load data
            $product = Product::findOrFail($id);
            
            \Log::info('Product found: ' . $product->product_name);
            \Log::info('Product stock: ' . $product->product_stock);
            \Log::info('Product status: ' . $product->product_status);
            
            // Store product data in component for direct access
            $this->selectedProductID = $id;
            $this->product_name = $product->product_name;
            $this->product_price = $product->product_price;
            
            // Dispatch event to open modal with product data
            $this->dispatch('openAddToCartModal', [
                'productId' => $id,
                'productData' => [
                    'id' => $product->id,
                    'name' => $product->product_name,
                    'price' => $product->product_price,
                    'stock' => $product->product_stock,
                    'status' => $product->product_status,
                    'image' => $product->product_image
                ]
            ])->to('normal-view.carts.add-to-cart');
            
            \Log::info('Add to cart modal event dispatched');
            
            // Also dispatch a global event as backup
            $this->dispatch('openAddToCartModal', [
                'productId' => $id,
                'productData' => [
                    'id' => $product->id,
                    'name' => $product->product_name,
                    'price' => $product->product_price,
                    'stock' => $product->product_stock,
                    'status' => $product->product_status,
                    'image' => $product->product_image
                ]
            ]);
            
            \Log::info('Global add to cart modal event dispatched');
            
        } catch (\Exception $e) {
            \Log::error('Error in addToCart: ' . $e->getMessage());
            $this->dispatch('toastr', data: [
                'type' => 'error',
                'message' => 'Error loading product details. Please try again.'
            ]);
        }
    }

    public function addToCartNow()
    {
        $this->validate([
            'quantity' => ['required', 'numeric', 'min:1', 'max:999'],
            'tooth_type' => ['required', 'string', 'min:1', 'not_regex:/^\s*$/'],
            'tooth_shade' => ['required', 'string', 'min:1', 'not_regex:/^\s*$/'],
            'jaw_side' => ['required', 'string', 'min:1', 'not_regex:/^\s*$/'],
            'cart_payment_method' => ['required', 'string'],
        ]);

        $cart = Cart::where('user_id', auth()->id())
            ->where('product_id', $this->productToBeCart->id)
            ->first();

        if ($cart) {
            $newQuantity = $cart->quantity + $this->quantity;
            if ($newQuantity > $this->productToBeCart->product_stock) {
                $this->addError('quantity', 'The total quantity exceeds available stock.');
                return;
            }
            $cart->update([
                'quantity' => $newQuantity,
                'tooth_type' => $this->tooth_type,
                'tooth_shade' => $this->tooth_shade,
                'jaw_side' => $this->jaw_side,
                'tooth_size' => $this->tooth_size,
                'additional_notes' => $this->additional_notes,
            ]);
        } else {
            Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $this->productToBeCart->id,
                'quantity' => $this->quantity,
                'tooth_type' => $this->tooth_type,
                'tooth_shade' => $this->tooth_shade,
                'jaw_side' => $this->jaw_side,
                'tooth_size' => $this->tooth_size,
                'additional_notes' => $this->additional_notes,
            ]);
        }

        $this->dispatch('toastr', data: ['type' => 'success', 'message' => 'Product added to cart successfully.']);
        $this->dispatch('closeModal');
        $this->dispatch('addTocartRefresh');
        $this->reset('quantity', 'tooth_type', 'tooth_shade', 'jaw_side', 'tooth_size', 'additional_notes');
        return;
    }

    public function getTotal()
    {
        $cartTotal = $this->carts->sum(function ($item) {
            return $item->product->product_price * $item->quantity;
        });

        return $cartTotal;
    }

    public function increaseQuantity($cartItemId)
    {
        \Log::info('=== INCREASE QUANTITY CALLED ===');
        \Log::info('Cart Item ID: ' . $cartItemId);
        
        $cart = Cart::with('product')->find($cartItemId);

        if ($cart && $cart->user_id === auth()->id()) {
            $newQuantity = $cart->quantity + 1;
            
            if ($newQuantity > $cart->product->product_stock) {
                $this->dispatch('toastr', data: ['type' => 'error', 'message' => 'The product stock is insufficient please reduce your cart quantity']);
                return;
            }
            
            $cart->update([
                'quantity' => $newQuantity,
            ]);
            
            \Log::info('Quantity updated to: ' . $newQuantity);
            $this->dispatch('toastr', data: ['type' => 'success', 'message' => 'Quantity updated']);
        } else {
            \Log::error('Cart not found or user mismatch');
        }
        return;
    }

    public function decreaseQuantity($itemId)
    {
        \Log::info('=== DECREASE QUANTITY CALLED ===');
        \Log::info('Cart Item ID: ' . $itemId);
        
        $cart = Cart::where('user_id', auth()->id())
            ->where('id', $itemId)
            ->first();

        if ($cart) {
            $updatedQuantity = $cart->quantity - 1;

            if ($updatedQuantity > 0) {
                $cart->update([
                    'quantity' => $updatedQuantity,
                ]);

                \Log::info('Quantity updated to: ' . $updatedQuantity);
                $this->dispatch('toastr', data: ['type' => 'success', 'message' => 'Quantity updated']);
                return;
            } else {
                $cart->delete();

                \Log::info('Cart item deleted');
                $this->dispatch('toastr', data: ['type' => 'success', 'message' => 'Cart item deleted']);
                $this->dispatch('addTocartRefresh');
                return;
            }
        } else {
            \Log::error('Cart not found');
        }
    }




    // public function checkOutAll()
    // {
    //     $allCart = Cart::all();

    //     foreach ($allCart as $all) {
    //         $transactionCode = 'AJM-' . Str::random(10);
    //         $product = Order::create([
    //             'user_id' => auth()->id(),
    //             'product_id' => $all->product->id,
    //             'order_quantity' => $all->quantity,
    //             'order_price' => $all->product->product_price,
    //             'order_total_amount' => $all->quantity * $all->product->product_price,
    //             'order_payment_method' => 'Cash on delivery',
    //             'order_status' => 'Pending',
    //             'transaction_code' => $transactionCode,
    //         ]);
    //         $all->user->update([
    //             'user_location' => $this->user_location
    //         ]);

    //         $product->save();
    //         $all->delete();
    //     }
    // }

    public function placeOrder()
    {
        $this->validate([
            'order_payment_method'  =>      'required',
            'user_location'         =>      'required|max:255',
            'order_quantity'        =>      ['required', 'numeric', 'min:1'],
            'tooth_type'            =>      ['required', 'string', 'min:1', 'not_regex:/^\s*$/'],
            'tooth_shade'           =>      ['required', 'string', 'min:1', 'not_regex:/^\s*$/'],
            'jaw_side'              =>      ['required', 'string', 'min:1', 'not_regex:/^\s*$/'],
        ]);

        $product = Product::find($this->orderPlaceOrder);
        $productQuantity = $product->product_stock;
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
                    'type'          =>          'success',
                    'title'         =>          'Ordered',
                    'message'       =>          'The product is added/changed to your existing order.' . '<br><br><a class="btn btn-primary" wire:navigate href="/orders">Go to Orders</a>'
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

                // Send notification for new order
                $notificationService = app(NotificationService::class);
                $notificationService->notifyOrderProgress($order, 'Pending', 'New order has been placed', [
                    'placed_by' => auth()->user()->name,
                    'placed_at' => now()->toISOString(),
                    'product_name' => $product->product_name
                ]);

                $this->dispatch('alert', alerts: [
                    'type'          =>          'success',
                    'title'         =>          'Ordered',
                    'message'       =>          'The product ordered successfully. Your transaction code is "' . $order->transaction_code . '"' . '<br><br><a class="btn btn-primary" wire:navigate href="/orders">Go to Orders</a>'
                ]);
            }

            $product->update([
                'product_stock' => $product->product_stock - $this->order_quantity,
                'product_sold' => $product->product_sold + $this->order_quantity
            ]);

            $this->dispatch('closeModal');
            return;
        }

        $this->addError('order_quantity', 'The product stock is insufficient or not available.');
    }

    public function toBuyNow($productId)
    {
        try {
            \Log::info('=== BUY NOW METHOD CALLED IN PRODUCTS INDEX ===');
            \Log::info('Product ID: ' . $productId);
            \Log::info('Component ID: ' . $this->getId());
            \Log::info('Component name: ' . $this->getName());
            
            // Verify product exists and load data
            $product = Product::findOrFail($productId);
            
            \Log::info('Product found: ' . $product->product_name);
            \Log::info('Product stock: ' . $product->product_stock);
            \Log::info('Product status: ' . $product->product_status);
            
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
            ])->to('normal-view.orders.buy-now');
            
            \Log::info('Buy now modal event dispatched');
            
            // Also dispatch a global event as backup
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
            
            \Log::info('Global buy now modal event dispatched');
            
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
        
        // Ensure product exists and has valid stock
        if (!$product || is_null($product->product_stock) || $product->product_stock === '') {
            $this->addError('order_quantity', 'Product information is not available.');
            return;
        }
        
        $maxStock = (int) $product->product_stock;

        $this->validate([
            'order_payment_method'  =>      'required',
            'user_location'         =>      'required|max:255',
            'order_quantity'        =>      ['required', 'numeric', 'min:1', 'max:' . $maxStock],
            'tooth_type'            =>      ['required', 'string', 'min:1', 'not_regex:/^\s*$/'],
            'tooth_shade'           =>      ['required', 'string', 'min:1', 'not_regex:/^\s*$/'],
            'jaw_side'              =>      ['required', 'string', 'min:1', 'not_regex:/^\s*$/'],
        ]);

        $productQuantity = $maxStock;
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
                $existingOrder->order_total_amount += ($this->order_quantity * $product->product_price);
                $existingOrder->save();

                $this->dispatch('alert', alerts: [
                    'type'          =>          'success',
                    'title'         =>          'Ordered',
                    'message'       =>          'The product is added/changed to your existing order.' . '<br><br><a class="btn btn-primary" wire:navigate href="/orders">Go to Orders</a>'
                ]);
            } else {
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

                // Send notification for new order
                $notificationService = app(NotificationService::class);
                $notificationService->notifyOrderProgress($order, 'Pending', 'New order has been placed', [
                    'placed_by' => auth()->user()->name,
                    'placed_at' => now()->toISOString(),
                    'product_name' => $product->product_name
                ]);

                $this->dispatch('alert', alerts: [
                    'type'          =>          'success',
                    'title'         =>          'Ordered',
                    'message'       =>          'The product ordered successfully. Your transaction code is "' . $order->transaction_code . '"' . '<br><br><a class="btn btn-primary" wire:navigate href="/orders">Go to Orders</a>'
                ]);
            }

            $product->update([
                'product_stock' => $product->product_stock - $this->order_quantity,
                'product_sold' => $product->product_sold + $this->order_quantity
            ]);

            $this->dispatch('closeModal');
            $adminId = User::whereHas('roles', function ($query) {
                $query->where('name', 'admin');
            })->pluck('id')->first();

            PlaceOrder::dispatch($product, $adminId);
            return;
        }

        if ($productStatus == 'Not Available') {
            $this->dispatch('toastr', data: [
                'type' => 'error',
                'message' => 'The product is Not Available'
            ]);
        } elseif ($product->product_stock == 0) {
            $this->dispatch('toastr', data: [
                'type' => 'warning',
                'message' => 'The product is out of stock'
            ]);
        } else {
            $this->dispatch('toastr', data: [
                'type' => 'warning',
                'message' => 'Only ' . $product->product_stock . ' items available in stock'
            ]);
        }
    }

    public function clearFilters()
    {
        $this->search = '';
        // $this->perPage = 15;
        $this->category_name = 'All';
        $this->sort = 'low_to_high';
        $this->product_rating = 'All';
        $this->resetPage();
    }

    #[On('resetInputs')]
    public function resetInputs()
    {
        $this->order_payment_method = '';
        $this->user_location = '';
        $this->order_quantity = 1;
        $this->tooth_type = '';
        $this->tooth_shade = '';
        $this->jaw_side = '';
        $this->tooth_size = '';
        $this->additional_notes = '';

        $this->resetValidation();
    }



    #[On('navigateFromOrders')]
    public function navigateFromOrders()
    {
        \Log::info('=== NAVIGATED FROM ORDERS PAGE - REFRESHING PRODUCTS COMPONENT ===');
        // Reset all modal states
        $this->resetModalStates();
        // Reset validation errors
        $this->resetValidation();
        // Force component refresh
        $this->mount();
        // Dispatch event to JavaScript for additional cleanup
        $this->dispatch('productsComponentRefreshed');
    }
    
    #[On('productsComponentRefreshed')]
    public function productsComponentRefreshed()
    {
        \Log::info('=== PRODUCTS COMPONENT REFRESHED EVENT ===');
        // This method can be used for additional cleanup if needed
    }


    public function render()
    {
        $product_categories = ProductCategory::all();
        $displayData = $this->displayProducts();

        return view(
            'livewire.normal-view.products.index',
            array_merge($displayData, [
                'product_categories' => $product_categories,
                'carts' => $this->carts,
                'total' => $this->getTotal(),
            ])
        );
    }
}
