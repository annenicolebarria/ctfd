<?php

namespace App\Livewire\NormalView\Orders;

use App\Models\Order;
use App\Models\QualityControlIssue;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Log;

class ReturnRequestForm extends Component
{
    use WithFileUploads;
    public $order;
    public $returnReason;
    public $returnMedia = [];

    public function mount($orderId)
    {
        $this->order = Order::where('id', $orderId)
            ->where('user_id', Auth::id())
            ->whereIn('order_status', ['Paid', 'Complete'])
            ->firstOrFail();
        $this->returnReason = '';
    }

    public function submitReturnRequest()
    {
        $this->validate([
            'returnReason' => 'required|string|max:1000',
            'returnMedia.*' => 'nullable|mimes:jpg,jpeg,png,mp4|max:20480',
        ]);

        $order = $this->order;

        // Upload all media
        $mediaPaths = [];
        if ($this->returnMedia) {
            foreach ($this->returnMedia as $media) {
                $mediaPaths[] = $media->store('refunds', 'public');
            }
        }

        // Update both refund + return fields
        $order->update([
            'refund_reason' => $this->returnReason,
            'refund_media' => $mediaPaths,
            'refund_status' => 'Pending',
            'return_reason' => $this->returnReason,
            'return_status' => 'Pending',
            'return_requested_at' => now(),
        ]);

        // 🟩 Send admin notification (for Return/Refund Request)
        app(\App\Services\NotificationService::class)->notifyReturnRequest(
            $order,
            'requested',
            "Customer {$order->user->name} requested a refund for order {$order->transaction_code}.",
            [
                'product_name' => $order->product->product_name ?? 'N/A',
                'total_amount' => $order->order_total_amount ?? 0,
            ]
        );

        // Show success message and redirect
        session()->flash('success', 'Your refund request has been submitted!');
        return redirect()->route('orders');
    }



    public function render()
    {
        return view('livewire.normal-view.orders.return-request-form');
    }
}