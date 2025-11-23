<?php

namespace App\Livewire\NormalView\Carts;

use App\Models\Cart;
use App\Models\Product;
use Livewire\Component;
use Livewire\Attributes\On;

class AddToCart extends Component
{
    public $productToBeCart;
    public $productId;
    public $quantity = 1;
    public $tooth_type;
    public $tooth_shade;
    public $jaw_side;
    public $tooth_size;
    public $additional_notes;
    public $cart_payment_method = 'Cash on Delivery';

    public function mount($productId = null)
    {
        // Ensure quantity is always initialized
        $this->quantity = 1;
        
        if ($productId) {
            $this->productToBeCart = Product::find($productId);
        }
    }

    public function incrementQuantity()
    {
        if ($this->productToBeCart && !is_null($this->productToBeCart->product_stock) && $this->productToBeCart->product_stock !== '') {
            $maxStock = (int) $this->productToBeCart->product_stock;
            if ($this->quantity < $maxStock) {
                $this->quantity++;
            }
        }
    }

    public function decrementQuantity()
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function updatedQuantity($value)
    {
        \Log::info('=== QUANTITY UPDATED ===');
        \Log::info('New quantity value: ' . $value);
        \Log::info('Quantity type: ' . gettype($value));
        
        // Clear any existing quantity errors
        $this->resetErrorBag('quantity');
        
        // Simple handling - just ensure it's numeric
        if (is_numeric($value) && $value > 0) {
            $this->quantity = (int) $value;
        } else {
            $this->quantity = 1;
        }
        
        \Log::info('Final quantity value: ' . $this->quantity);
    }

    public function addToCartNow()
    {
        // Debug logging
        \Log::info('=== ADD TO CART NOW METHOD CALLED ===');
        \Log::info('Quantity value: ' . $this->quantity);
        \Log::info('Quantity type: ' . gettype($this->quantity));
        \Log::info('Product exists: ' . ($this->productToBeCart ? 'Yes' : 'No'));
        
        if ($this->productToBeCart) {
            \Log::info('Product name: ' . $this->productToBeCart->product_name);
            \Log::info('Product stock: ' . $this->productToBeCart->product_stock);
        }
        
        // Clear any existing errors first
        $this->resetErrorBag();
        
        // Ensure product exists and has valid stock
        if (!$this->productToBeCart) {
            \Log::error('Product not loaded - productToBeCart is null');
            \Log::info('Attempting to load product from database as fallback');
            
            // Try to load product from database as fallback
            $this->loadProductFromDatabase();
            
            if (!$this->productToBeCart) {
                \Log::error('All fallback methods failed - product still not available');
                $this->addError('quantity', 'Product information is not available. Please close and reopen the modal.');
                return;
            }
        }
        
        \Log::info('Product validation passed - Product: ' . $this->productToBeCart->product_name);
        
        if (is_null($this->productToBeCart->product_stock) || $this->productToBeCart->product_stock === '') {
            \Log::error('Product stock not available - product_stock is null or empty string');
            $this->addError('quantity', 'Product stock information is not available.');
            return;
        }
        
        // Convert product_stock to integer for validation
        $maxStock = (int) $this->productToBeCart->product_stock;
        \Log::info('Max stock: ' . $maxStock);
        
        // Ensure quantity is properly set - if not, set to 1
        if (empty($this->quantity) || !is_numeric($this->quantity)) {
            \Log::info('Quantity was empty or not numeric, setting to 1');
            $this->quantity = 1;
        } else {
            $this->quantity = (int) $this->quantity;
        }
        
        // Ensure quantity is within valid range
        if ($this->quantity < 1) {
            $this->quantity = 1;
        }
        if ($this->quantity > $maxStock) {
            $this->quantity = $maxStock;
        }
        
        \Log::info('Final quantity value: ' . $this->quantity);
        
        // Use only Laravel's built-in validation - no manual checks
        $this->validate([
            'quantity' => ['required', 'numeric', 'min:1', 'max:' . $maxStock],
            'tooth_type' => ['required', 'string', 'min:1', 'not_regex:/^\s*$/'],
            'tooth_shade' => ['required', 'string', 'min:1', 'not_regex:/^\s*$/'],
            'jaw_side' => ['required', 'string', 'min:1', 'not_regex:/^\s*$/'],
        ]);
        
        \Log::info('Validation passed successfully');

        $cart = Cart::where('user_id', auth()->id())
            ->where('product_id', $this->productToBeCart->id)
            ->first();

        if ($cart) {
            $newQuantity = $cart->quantity + $this->quantity;
            if ($newQuantity > $maxStock) {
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

        $this->dispatch('toastr', data: [
            'type' => 'success',
            'message' => 'Product added to cart successfully.'
        ]);
        $this->dispatch('closeModal');
        $this->dispatch('addTocartRefresh');
        $this->reset('quantity');
    }

    #[On('openAddToCartModal')]
    public function openAddToCartModal($data)
    {
        \Log::info('=== ADD TO CART MODAL EVENT RECEIVED ===');
        \Log::info('Event data received: ' . json_encode($data));
        
        $productId = $data['productId'] ?? null;
        $productData = $data['productData'] ?? null;
        
        \Log::info('Product ID: ' . $productId);
        \Log::info('Product Data: ' . json_encode($productData));
        
        if ($productId) {
            try {
                // Load the actual product from database to ensure all fields are properly set
                $this->productToBeCart = \App\Models\Product::find($productId);
                
                if (!$this->productToBeCart) {
                    \Log::error('Product not found with ID: ' . $productId);
                    $this->addError('quantity', 'Product not found. Please try again.');
                    return;
                }
                
                \Log::info('Product loaded from database: ' . $this->productToBeCart->product_name);
                \Log::info('Product stock: ' . $this->productToBeCart->product_stock);
                \Log::info('Product status: ' . $this->productToBeCart->product_status);
                
                // Clear any existing errors
                $this->resetErrorBag();
                
                // Set form values
                $this->quantity = 1;
                $this->cart_payment_method = 'Cash on Delivery';
                $this->tooth_type = '';
                $this->tooth_shade = '';
                $this->jaw_side = '';
                $this->tooth_size = '';
                $this->additional_notes = '';
                
            } catch (\Exception $e) {
                \Log::error('Error loading product: ' . $e->getMessage());
                $this->addError('quantity', 'Error loading product. Please try again.');
            }
        } else {
            \Log::error('No product ID provided');
            $this->addError('quantity', 'No product ID provided. Please try again.');
        }
    }

    public function addToCart($productId)
    {
        $this->productToBeCart = \App\Models\Product::find($productId);
        $this->quantity = 1;
        $this->tooth_type = '';
        $this->tooth_shade = '';
        $this->jaw_side = '';
        $this->tooth_size = '';
        $this->additional_notes = '';
    }

    public function setQuantity($value)
    {
        \Log::info('=== SET QUANTITY METHOD CALLED ===');
        \Log::info('Value received: ' . $value);
        \Log::info('Value type: ' . gettype($value));
        
        if (is_numeric($value) && $value > 0) {
            $this->quantity = (int) $value;
            \Log::info('Quantity set to: ' . $this->quantity);
        } else {
            $this->quantity = 1;
            \Log::info('Invalid quantity, set to 1');
        }
        
        // Clear any quantity errors
        $this->resetErrorBag('quantity');
        
        // Force a re-render to ensure the field is updated
        $this->dispatch('$refresh');
    }

    public function initializeQuantity()
    {
        \Log::info('=== INITIALIZE QUANTITY METHOD CALLED ===');
        $this->quantity = 1;
        $this->resetErrorBag('quantity');
        \Log::info('Quantity initialized to: ' . $this->quantity);
    }

    public function loadProduct($productId)
    {
        \Log::info('=== LOAD PRODUCT METHOD CALLED ===');
        \Log::info('Product ID: ' . $productId);
        
        $this->productId = $productId;
        $product = Product::find($productId);
        
        if ($product) {
            $this->productToBeCart = $product;
            $this->quantity = 1;
            $this->resetErrorBag();
            \Log::info('Product loaded: ' . $product->product_name);
        } else {
            \Log::error('Product not found with ID: ' . $productId);
            $this->addError('quantity', 'Product not found.');
        }
    }

    #[On('openModalWithProduct')]
    public function openModalWithProduct($data)
    {
        \Log::info('=== OPEN MODAL WITH PRODUCT EVENT RECEIVED ===');
        \Log::info('Event data: ' . json_encode($data));
        
        $productId = $data['productId'] ?? $data;
        \Log::info('Product ID: ' . $productId);
        
        $product = Product::find($productId);
        
        if ($product) {
            $this->productId = $productId;
            $this->productToBeCart = $product;
            $this->quantity = 1;
            $this->cart_payment_method = 'Cash on Delivery';
            
            // Reset form fields
            $this->tooth_type = '';
            $this->tooth_shade = '';
            $this->jaw_side = '';
            $this->tooth_size = '';
            $this->additional_notes = '';
            
            $this->resetErrorBag();
            \Log::info('Modal opened with product: ' . $product->product_name);
        } else {
            \Log::error('Product not found with ID: ' . $productId);
            $this->addError('quantity', 'Product not found.');
        }
    }

    private function loadProductFromDatabase()
    {
        \Log::info('=== LOADING PRODUCT FROM DATABASE ===');
        
        // Use stored product ID or try to get from request/session
        $productId = $this->productId ?? request('product_id') ?? session('current_product_id');
        
        if ($productId) {
            \Log::info('Found product ID: ' . $productId);
            $product = Product::find($productId);
            
            if ($product) {
                $this->productToBeCart = $product;
                \Log::info('Product loaded from database: ' . $product->product_name);
            } else {
                \Log::error('Product not found in database with ID: ' . $productId);
            }
        } else {
            \Log::error('No product ID available for fallback loading');
        }
    }

    public function closeModal()
    {
        \Log::info('=== ADD TO CART MODAL CLOSE REQUESTED ===');
        $this->resetComponent();
        $this->dispatch('closeSpecificModal', ['modalId' => 'addToCart']);
    }

    #[On('closedModal')]
    public function closedModal()
    {
        $this->resetComponent();
    }

    #[On('livewire:navigated')]
    public function onNavigated()
    {
        // Reset modal state when navigating between pages
        $this->resetComponent();
    }


    private function resetComponent()
    {
        $this->productToBeCart = null;
        $this->productId = null;
        $this->quantity = 1;
        $this->tooth_type = '';
        $this->tooth_shade = '';
        $this->jaw_side = '';
        $this->tooth_size = '';
        $this->additional_notes = '';
        $this->cart_payment_method = 'Cash on Delivery';
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.normal-view.carts.add-to-cart');
    }
}
