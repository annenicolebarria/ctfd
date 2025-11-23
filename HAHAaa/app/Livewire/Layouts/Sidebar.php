<?php

namespace App\Livewire\Layouts;

use App\Models\Contact;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class Sidebar extends Component
{
    public $ordersCount = 0;
    public $pendingReturnsCount = 0;

    #[On('cancelOrderByUser')]
    #[On('repurchaseAndSubmitRating')]
    #[On('placeOrderByUser')]
    #[On('paidSettlement')]
    public function count()
    {
        $usersCount = User::where('id', '<>', auth()->id())->count();
        $productsCount = Product::count();
        $feedbacks = Contact::count();
        $categoriesCount = ProductCategory::count();
        $ordersCount = Order::where('order_status', '!=', 'Paid')
            ->where('order_status', '!=', 'Cancelled')
            ->count();
        $productSalesCount = Order::where('order_status', 'Paid')->count();

        return compact(
            'usersCount',
            'productsCount',
            'categoriesCount',
            'ordersCount',
            'productSalesCount',
            'feedbacks'
        );
    }

    public function logout()
    {
        \Log::info('Sidebar logout method called');
        
        try {
            // Capture user data before logout
            $userName = auth()->user()?->name ?? 'User';
            $userId = auth()->user()?->id;
            \Log::info('Logging out user: ' . $userName);
            
            // Log logout event before actually logging out
            if ($userId) {
                AuditService::logLogout($userId);
            }
            
            // Use JavaScript to submit the hidden form with CSRF token
            $this->js('
                const form = document.getElementById("logout-form");
                if (form) {
                    form.submit();
                } else {
                    // Fallback: create form dynamically
                    const dynamicForm = document.createElement("form");
                    dynamicForm.method = "POST";
                    dynamicForm.action = "/logout";
                    dynamicForm.style.display = "none";
                    
                    const csrfToken = document.querySelector(\'meta[name="csrf-token"]\')?.getAttribute("content");
                    if (csrfToken) {
                        const csrfInput = document.createElement("input");
                        csrfInput.type = "hidden";
                        csrfInput.name = "_token";
                        csrfInput.value = csrfToken;
                        dynamicForm.appendChild(csrfInput);
                    }
                    
                    document.body.appendChild(dynamicForm);
                    dynamicForm.submit();
                }
            ');
            
        } catch (\Exception $e) {
            \Log::error('Sidebar logout error: ' . $e->getMessage());
            
            // Fallback to direct redirect
            $this->js('window.location.href = "/login";');
        }
    }

    public function mount()
    {
        $this->ordersCount = Order::whereIn('order_status', ['Pending', 'Processing Order', 'To Deliver', 'Delivered'])
            ->count();
            
        $this->pendingReturnsCount = Order::where('return_status', 'Pending')
            ->count();
    }

    public function render()
    {
        return view('livewire.layouts.sidebar', $this->count());
    }
}
