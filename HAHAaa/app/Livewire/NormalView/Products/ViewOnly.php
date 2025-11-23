<?php

namespace App\Livewire\NormalView\Products;

use App\Models\Product;
use App\Models\ProductCategory;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

class ViewOnly extends Component
{

    #[Title("Products")]

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    // public $perPage = 15;
    public $category_name = 'All';
    public $sort = 'low_to_high';
    public $product_rating = 'All';
    public $productView = null;
    public $allDisplayProducts;
    public $defaultPage = 20;
    public $loadMorePlus = 20;
    public $orderToBuy;
    public $orderPlaceOrder;
    public $order_quantity = 1;
    public $order_payment_method;
    public $user_location;

    use WithPagination;

    public function loadMore()
    {
        $this->defaultPage += $this->loadMorePlus;
    }

    public function updatedSearch($value) {
        $this->dispatch('searchData', search: $value);
    }

    public function mount()
    {
        $this->allDisplayProducts = Product::count();
    }

    public function displayProducts()
    {
        $query = Product::with('product_category')->search($this->search);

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


        $products = $query->paginate($this->defaultPage);

        return compact('products');
    }

    public function view($id)
    {
        $this->productView = Product::find($id);
    }

    #[On('closedModal')]
    public function closedModal()
    {
        $this->productView = null;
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

    public function toBuyNow($productId)
    {
        if (!auth()->check()) {
            return redirect('/login');
        }
        $this->orderToBuy = \App\Models\Product::findOrFail($productId);
        $this->orderPlaceOrder = $productId;
        $this->order_quantity = 1;
        if (auth()->check()) {
            $this->user_location = auth()->user()->user_location;
        }
    }

    public function orderPlaceOrderItem()
    {
        $product = \App\Models\Product::find($this->orderPlaceOrder);
        $this->validate([
            'order_payment_method'  =>      'required',
            'user_location'         =>      'required|max:255',
            'order_quantity'        =>      ['required', 'numeric', 'min:1'],
        ]);
        $productQuantity = $product->product_stock;
        $productStatus = $product->product_status;
        if ($productStatus == 'Available' && $productQuantity >= $this->order_quantity) {
            $existingOrder = \App\Models\Order::where([
                ['user_id', auth()->id()],
                ['product_id', $product->id],
                ['order_status', 'Pending']
            ])->first();
            if ($existingOrder) {
                $user = \App\Models\User::where('id', auth()->user()->id);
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
                $transactionCode = 'AJM-' . \Illuminate\Support\Str::random(10);
                $order = new \App\Models\Order();
                $order->user_id = auth()->id();
                $order->product_id = $product->id;
                $order->order_quantity = $this->order_quantity;
                $order->order_price = $product->product_price;
                $order->order_total_amount = $this->order_quantity * $product->product_price;
                $order->order_payment_method = $this->order_payment_method;
                $order->order_status = 'Pending';
                $order->transaction_code = $transactionCode;
                $order->save();
                $user = \App\Models\User::where('id', auth()->user()->id);
                $user->update([
                    'user_location' => $this->user_location
                ]);
                $this->dispatch('alert', alerts: [
                    'type'          =>          'success',
                    'title'         =>          'Ordered',
                    'message'       =>          'The product ordered successfully. Your transaction code is "' . $order->transaction_code . '"' . '<br><br><a class="btn btn-primary" wire:navigate href="/orders">Go to Orders</a>'
                ]);
            }
            $product->product_stock -= $this->order_quantity;
            $product->product_sold += $this->order_quantity;
            $product->save();
            $this->dispatch('closeModal');
            return;
        } else {
            if ($productStatus == 'Not Available') {
                $this->dispatch('toastr',  ['type' => 'error', 'message' => 'The product is Not Available']);
                return;
            } elseif ($product->product_stock == 0) {
                $this->dispatch('toastr',  ['type' => 'warning', 'message' => 'The product is out of stock']);
                return;
            } else {
                $this->dispatch('toastr',  ['type' => 'info', 'message' => 'The product stock is insufficient please reduce your cart quantity']);
                return;
            }
        }
    }

    #[On('resetInputs')]
    public function resetInputs()
    {
        $this->order_payment_method = '';
        $this->user_location = '';
        $this->resetValidation();
    }

    public function render()
    {
        $product_categories = ProductCategory::all();

        return view('livewire.normal-view.products.view-only', $this->displayProducts(), ['product_categories' => $product_categories]);
    }
}
