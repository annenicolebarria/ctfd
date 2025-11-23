<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\QualityControlIssue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OrderDetailsController extends Controller
{
    public function show($orderId)
    {
        $order = Order::with(['product', 'user'])->findOrFail($orderId);
        return view('orders.details', compact('order'));
    }
    
    public function cancelOrder(Request $request, $orderId)
    {
        try {
            Log::info('=== CANCEL ORDER HTTP REQUEST ===');
            Log::info('Order ID: ' . $orderId);
            Log::info('User ID: ' . auth()->id());
            
            $order = Order::find($orderId);
            
            if (!$order) {
                Log::error('Order not found with ID: ' . $orderId);
                return response()->json([
                    'success' => false,
                    'message' => 'Order not found. Please try again.'
                ], 404);
            }
            
            // Verify the order belongs to the authenticated user
            if ($order->user_id !== auth()->id()) {
                Log::error('User ' . auth()->id() . ' tried to cancel order ' . $orderId . ' belonging to user ' . $order->user_id);
                return response()->json([
                    'success' => false,
                    'message' => 'You are not authorized to cancel this order.'
                ], 403);
            }
            
            Log::info('Order found - Status: ' . $order->order_status);
            
            // Check if order can be cancelled
            if (in_array($order->order_status, ['Pending', 'Processing Order', 'To Deliver'])) {
                Log::info('Order can be cancelled, proceeding with cancellation...');
                
                // Simple cancellation - just update the status
                $order->order_status = 'Cancelled';
                $order->cancellation_reason = 'Order cancelled by customer';
                $order->cancellation_category = 'customer_request';
                
                if ($order->save()) {
                    Log::info('Order cancelled successfully');
                    
                    return response()->json([
                        'success' => true,
                        'message' => 'Order cancelled successfully',
                        'order_id' => $order->id,
                        'new_status' => 'Cancelled'
                    ]);
                } else {
                    Log::error('Failed to save order');
                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to update order status. Please try again.'
                    ], 500);
                }
                
            } else {
                Log::info('Order cannot be cancelled due to status: ' . $order->order_status);
                return response()->json([
                    'success' => false,
                    'message' => 'This order cannot be cancelled. Current status: ' . $order->order_status
                ], 400);
            }
            
        } catch (\Exception $e) {
            Log::error('Error cancelling order: ' . $e->getMessage());
            Log::error('Error trace: ' . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'Error cancelling order: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function testCancel($orderId)
    {
        try {
            Log::info('=== TEST CANCEL ORDER ===');
            Log::info('Order ID: ' . $orderId);
            Log::info('User ID: ' . auth()->id());
            
            $order = Order::find($orderId);
            
            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order not found with ID: ' . $orderId
                ], 404);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Test successful',
                'order_id' => $order->id,
                'order_status' => $order->order_status,
                'user_id' => auth()->id(),
                'order_user_id' => $order->user_id,
                'can_cancel' => in_array($order->order_status, ['Pending', 'Processing Order', 'To Deliver'])
            ]);
            
        } catch (\Exception $e) {
            Log::error('Test cancel error: ' . $e->getMessage());
            Log::error('Test error trace: ' . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'Test error: ' . $e->getMessage()
            ], 500);
        }
    }
} 