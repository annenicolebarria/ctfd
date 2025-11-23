<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderDetailsController extends Controller
{
    public function show($orderId)
    {
        $order = Order::with(['user', 'product', 'courierAdmin'])->findOrFail($orderId);
        return view('admin.orders.details', compact('order'));
    }
} 