<?php

namespace App\Livewire\Courier;

use Livewire\Component;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    public $orders;

    public function mount()
    {
        // Only allow courier_admins
        if (!Auth::user() || !Auth::user()->hasRole('courier_admin')) {
            abort(403, 'Unauthorized');
        }
        $this->orders = Order::where('courier_admin_id', Auth::id())->orderByDesc('created_at')->get();
    }

    public function render()
    {
        return view('livewire.courier.dashboard');
    }
}
