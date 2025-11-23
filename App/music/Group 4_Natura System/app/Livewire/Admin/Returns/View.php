<?php

namespace App\Livewire\Admin\Returns;

use App\Models\Order;
use App\Services\NotificationService;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class View extends Component
{
    public $order;
    public $processingNote;

    public function mount($orderId)
    {
        $this->order = Order::with(['user', 'product'])->findOrFail($orderId);
        $this->processingNote = '';
    }

    public function approveReturn()
    {
        $this->validate([
            'processingNote' => 'required|min:10|max:500'
        ]);
        $this->order->update([
            'return_status' => 'Approved',
            'return_processed_at' => now(),
            'return_processed_by' => Auth::user()->name,
        ]);
        // Update product stock if return
        if ($this->order->return_status === 'Approved') {
            $product = $this->order->product;
            $product->product_stock += $this->order->order_quantity;
            $product->save();
        }

        // Send notification for return approval
        $notificationService = app(NotificationService::class);
        $notificationService->notifyReturnRequest($this->order, 'approved', 'Return request has been approved', [
            'approved_by' => Auth::user()->name,
            'approved_at' => now()->toISOString(),
            'processing_note' => $this->processingNote
        ]);

        session()->flash('success', 'Return request approved successfully.');
        return redirect()->route('admin.returns');
    }

    public function rejectReturn()
    {
        $this->validate([
            'processingNote' => 'required|min:10|max:500'
        ]);
        $this->order->update([
            'return_status' => 'Rejected',
            'return_processed_at' => now(),
            'return_processed_by' => Auth::user()->name,
        ]);

        // Send notification for return rejection
        $notificationService = app(NotificationService::class);
        $notificationService->notifyReturnRequest($this->order, 'rejected', 'Return request has been rejected', [
            'rejected_by' => Auth::user()->name,
            'rejected_at' => now()->toISOString(),
            'processing_note' => $this->processingNote
        ]);

        session()->flash('success', 'Return request rejected.');
        return redirect()->route('admin.returns');
    }

    public function render()
    {
        return view('livewire.admin.returns.view');
    }
} 