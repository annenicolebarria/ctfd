<?php

namespace App\Livewire\NormalView\Orders;

use App\Models\Order;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithFileUploads;

class CancelOrder extends Component
{
    use WithFileUploads;

    public $cancel = null;
    public $cancelled = null;
    public $cancelMedia = [];
    public $cancellationReason = '';
    public $cancellationCategory = '';

    #[On('toCancel')]
    public function toCancel($orderId)
    {
        \Log::info('=== TO CANCEL METHOD CALLED ===');
        \Log::info('Order ID: ' . $orderId);

        $this->cancel = Order::find($orderId);
        $this->cancelled = $orderId;

        \Log::info('Cancel order set: ' . ($this->cancel ? 'Yes' : 'No'));
        if ($this->cancel) {
            \Log::info('Order status: ' . $this->cancel->order_status);
            \Log::info('Product name: ' . $this->cancel->product->product_name);
        }

        // Dispatch event to open modal
        \Log::info('Dispatching openCancelModal event');
        $this->dispatch('openCancelModal');
    }

    public function closeCancelModal()
    {
        $this->reset(['cancellationReason', 'cancellationCategory', 'cancelMedia']);
        $this->dispatch('closeModal');
    }

    public function confirmCancellation()
    {
        \Log::info('confirmCancellation method called for order: ' . $this->cancelled);
        // Directly call cancelOrder without confirmation dialog
        $this->cancelOrder();
    }

    public function cancelOrder()
    {
        try {
            $this->validate([
                'cancellationReason' => 'required|string|min:10',
                'cancellationCategory' => 'required|string',
            ]);

            $order = Order::find($this->cancelled);

            if ($order) {
                // Update order status to cancelled
                $order->update([
                    'order_status' => 'Cancelled',
                    'cancellation_reason' => $this->cancellationReason,
                    'cancellation_category' => $this->cancellationCategory,
                    'cancel_media' => $this->cancelMedia ?: null,
                ]);
                // ✅ Notify Admin about user cancellation
                try {
                    $notify = app(\App\Services\NotificationService::class);
                    $notify->notifyProductSalesActivity('cancelled_order', [
                        'order_code' => $order->transaction_code ?? null,
                        'customer_name' => $order->user->name ?? 'Unknown',
                        'product_name' => $order->product->product_name ?? 'Unknown Product',
                    ]);
                } catch (\Exception $e) {
                    \Log::error('Failed to send user cancellation notification: ' . $e->getMessage());
                }

                $this->dispatch('toastr', data: [
                    'type' => 'success',
                    'message' => 'Order cancelled successfully.'
                ]);

                $this->dispatch('closeModal');
                $this->dispatch('cleanupModals');
                $this->dispatch('refreshProductsPage');
                $this->reset(['cancellationReason', 'cancellationCategory', 'cancelMedia', 'cancel', 'cancelled']);
            }
        } catch (\Exception $e) {
            \Log::error('Error cancelling order: ' . $e->getMessage());
            $this->dispatch('toastr', data: [
                'type' => 'error',
                'message' => 'Error cancelling order. Please try again.'
            ]);
        }
    }

    #[On('closedModal')]
    public function closedModal()
    {
        $this->cancel = null;
        $this->cancelled = null;
        $this->reset(['cancellationReason', 'cancellationCategory', 'cancelMedia']);
    }

    public function render()
    {
        return view('livewire.normal-view.orders.cancel-order');
    }
}
