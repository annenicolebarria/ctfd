<?php

namespace App\Livewire\NormalView\Orders;

use App\Events\CancelOrder;
use App\Events\RepurchaseAndSubmitRating;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\QualityControlIssue;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

class Index extends Component
{
    use WithFileUploads;

    #[Title('My Orders')]
    public $refunds;
    public $grandTotalRefund;
    public $recents;
    public $pendings;

    public $grandTotalPending;
    public $grandTotalRecent;
    public $grandTotalCancelled;
    public $cancels;
    public $toRemoved;
    public $removedOrder;
    public $receive;
    public $received;
    public $product_rating;
    public $product;
    public $orders;
    public $order_quantity;
    public $user_rating;
    public $returnReason;
    public $selectedOrderId;
    public $showReturnModal = false;
    public $cancelMedia = [];
    public $cancellationReason = '';
    public $cancellationCategory = '';
    public $showCancelModal = false;
    public $selectedOrderForFeedback = null;
    public $feedbackImages = [];
    public $feedbackComment = '';
    public $feedbackCategory = '';
    public $showFeedbackModal = false;
    public $cancel = null;
    public $cancelled = null;

    protected $rules = [
        'cancellationReason' => 'required|min:10',
        'cancellationCategory' => 'required',
        'cancelMedia.*' => 'image',
        'feedbackComment' => 'required|min:10',
        'feedbackCategory' => 'required',
        'feedbackImages.*' => 'image'
    ];

    protected function rules()
    {
        // If we're in cancellation mode, only validate cancellation fields
        if ($this->cancelled) {
            return [
                'cancellationReason' => 'required|min:10',
                'cancellationCategory' => 'required',
                'cancelMedia.*' => 'image'
            ];
        }

        // If we're in feedback mode, only validate feedback fields
        if ($this->selectedOrderForFeedback) {
            return [
                'feedbackComment' => 'required|min:10',
                'feedbackCategory' => 'required',
                'feedbackImages.*' => 'image'
            ];
        }

        // Default rules
        return $this->rules;
    }

    public function mount()
    {
        $userId = auth()->id();

        // Debug: Initialize feedback modal state
        $this->showFeedbackModal = false;
        $this->pendings = Order::with(['product', 'user'])
            ->where('user_id', $userId)
            ->whereIn('order_status', [
                'Pending',
                'Processing Order',
                'Ready for Packaging',  // ✅ Add this
                'To Deliver',
                'Shipped Out',          // ✅ Optional: if you use it
                'Delivered',
                'Paid'                  // ✅ Optional: show until completed
            ])
            ->orderBy('created_at', 'desc')
            ->get();

        $this->grandTotalPending = $this->pendings->sum('order_total_amount');


        $this->recents = Order::with(['product', 'user'])
            ->where('user_id', $userId)
            ->whereIn('order_status', ['Paid', 'Complete'])
            ->whereNull('refund_status') // exclude refund/return items
            ->whereNull('return_status')
            ->orderBy('created_at', 'desc')
            ->get();


        $this->grandTotalRecent = $this->recents->sum('order_total_amount');

        $this->cancels = Order::with(['product', 'user'])
            ->where('user_id', $userId)
            ->where('order_status', 'Cancelled')
            ->orderBy('created_at', 'desc')
            ->get();

        // Debug: Log cancelled orders count

        $this->grandTotalCancelled = $this->cancels->sum('order_total_amount');
        $this->refunds = Order::with(['product', 'user'])
            ->where('user_id', $userId)
            ->where(function ($q) {
                $q->whereNotNull('refund_status')
                    ->orWhereNotNull('return_status');
            })
            ->orderBy('return_requested_at', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();


        $this->grandTotalRefund = $this->refunds->sum('order_total_amount');

    }

    #[On('isRefresh')]
    public function isRefresh()
    {
        // Reset component state to prevent stuck modals
        $this->reset(['cancel', 'cancelled', 'cancellationReason', 'cancellationCategory', 'cancelMedia']);
        $this->mount();
    }

    // public function toRemove($orderId)
    // {
    //     $this->toRemoved = Order::find($orderId);

    //     $this->removedOrder = $orderId;
    // }

    // public function removeOrder()
    // {
    //     $order = Order::where('id', $this->removedOrder)->first();

    //     $order->delete();

    //     alert()->info('Removed', 'The order has been removed successfully');

    //     return $this->redirect('/orders', navigate: true);
    // }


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

        // Also try to dispatch a toast notification to confirm the method was called
        $this->dispatch('toastr', data: [
            'type' => 'info',
            'message' => 'Cancel Order method called for Order ID: ' . $orderId
        ]);
    }

    #[On('cancelOrderDirectly')]
    public function cancelOrderDirectly($orderId)
    {
        \Log::info('=== CANCEL ORDER DIRECTLY METHOD CALLED ===');
        \Log::info('Order ID: ' . $orderId);
        \Log::info('User ID: ' . auth()->id());
        \Log::info('Method called at: ' . now());

        // Immediately dispatch a response to close loading dialog
        $this->dispatch('loadingComplete');

        // Add a small delay to ensure the UI is responsive
        usleep(100000); // 0.1 second delay

        try {
            $order = Order::find($orderId);

            if (!$order) {
                \Log::error('Order not found with ID: ' . $orderId);
                $this->dispatch('alert', alerts: [
                    'title' => 'Error',
                    'type' => 'error',
                    'message' => 'Order not found. Please try again.'
                ]);
                return;
            }

            \Log::info('Order found - Status: ' . $order->order_status);
            \Log::info('User ID: ' . auth()->id());
            \Log::info('Order User ID: ' . $order->user_id);

            // Check if order can be cancelled (only pending and processing orders can be cancelled)
            if (in_array($order->order_status, ['Pending', 'Processing Order', 'To Deliver'])) {
                \Log::info('Order can be cancelled, proceeding with cancellation...');
                // Cancel the order and move to cancelled status
                $order->order_status = 'Cancelled';
                $order->cancellation_reason = 'Order cancelled by customer';
                $order->cancellation_category = 'customer_request';
                $order->save();

                // Create Quality Control Issue
                try {
                    QualityControlIssue::create([
                        'order_id' => $order->id,
                        'user_id' => auth()->id(),
                        'issue_type' => 'cancellation',
                        'category' => 'customer_request',
                        'description' => 'Order cancelled by customer',
                        'reason' => 'Order cancelled by customer',
                        'severity' => 'low',
                        'status' => 'open'
                    ]);
                } catch (Exception $e) {
                    \Log::error('Error creating QC issue: ' . $e->getMessage());
                }

                // Refresh the orders data to show updated status
                $this->mount();

                // Show success message
                $this->dispatch('alert', alerts: [
                    'title' => 'Order Cancelled Successfully',
                    'type' => 'success',
                    'message' => 'Your order #' . $order->id . ' has been cancelled and moved to the Cancelled Orders section. You can view the details by clicking the "View Details" button.'
                ]);

                // Dispatch event to refresh the page and switch to cancelled orders tab
                $this->dispatch('isRefresh');

                // Dispatch event to switch to cancelled orders tab
                $this->dispatch('switchToCancelledTab');

            } else {
                \Log::info('Order cannot be cancelled due to status: ' . $order->order_status);
                $this->dispatch('alert', alerts: [
                    'title' => 'Sorry',
                    'type' => 'error',
                    'message' => 'This order cannot be cancelled. Current status: ' . $order->order_status
                ]);
            }

        } catch (\Exception $e) {
            \Log::error('Error cancelling order: ' . $e->getMessage());
            $this->dispatch('alert', alerts: [
                'title' => 'Error',
                'type' => 'error',
                'message' => 'Error cancelling order. Please try again.'
            ]);
        }
    }


    public function closeCancelModal()
    {
        $this->reset(['cancellationReason', 'cancellationCategory', 'cancelMedia', 'cancel', 'cancelled']);
        $this->dispatch('closeModal');
    }

    public function confirmCancelOrder()
    {
        \Log::info('confirmCancelOrder method called for order: ' . $this->cancelled);
        // Directly call cancelOrder without confirmation dialog
        $this->cancelOrder();
    }

    #[On('closedModal')]
    public function closedModal()
    {
        $this->cancel = null;
        $this->cancelled = null;
        $this->reset(['cancellationReason', 'cancellationCategory', 'cancelMedia']);
    }


    public function cancelOrder()
    {
        \Log::info('=== CANCEL ORDER METHOD CALLED ===');
        \Log::info('Cancellation Reason: ' . $this->cancellationReason);
        \Log::info('Cancellation Category: ' . $this->cancellationCategory);
        \Log::info('Cancelled Order ID: ' . $this->cancelled);

        try {
            $this->validate([
                'cancellationReason' => 'required|min:10',
                'cancellationCategory' => 'required',
                'cancelMedia.*' => 'nullable|image'
            ], [
                'cancellationReason.required' => 'The cancellation reason field is required.',
                'cancellationReason.min' => 'The cancellation reason must be at least 10 characters.',
                'cancellationCategory.required' => 'The cancellation category field is required.',
                'cancelMedia.*.image' => 'The uploaded file must be an image.'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {

            // Show detailed validation error alert
            $errorMessages = [];
            foreach ($e->errors() as $field => $messages) {
                $errorMessages[] = $field . ': ' . implode(', ', $messages);
            }

            $this->dispatch('alert', alerts: [
                'title' => 'Validation Error',
                'type' => 'error',
                'message' => 'Validation failed: ' . implode(' | ', $errorMessages)
            ]);
            return;
        }

        $order = Order::where('id', $this->cancelled)->first();

        // Debug: Log order details
        if (!$order) {
            $this->dispatch('alert', alerts: [
                'title' => 'Error',
                'type' => 'error',
                'message' => 'Order not found. Please try again.'
            ]);
            return;
        }

        // Get the product associated with the order
        $product = Product::find($order->product_id);
        if (!$product) {
            $this->dispatch('alert', alerts: [
                'title' => 'Error',
                'type' => 'error',
                'message' => 'Product not found for this order. Please try again.'
            ]);
            return;
        }


        $data = [
            'title' => '',
            'type' => '',
            'message' => ''
        ];

        $mediaPaths = [];
        if ($this->cancelMedia) {
            foreach ($this->cancelMedia as $media) {
                $mediaPaths[] = $media->store('cancellations', 'public');
            }
        }


        // Check if order can be cancelled
        if (in_array($order->order_status, ['Pending', 'Processing Order', 'To Deliver', 'Delivered', 'Paid', 'Complete'])) {
            // Cancel the order and move to cancelled status
            $order->order_status = 'Cancelled';
            $order->cancellation_reason = $this->cancellationReason;
            $order->cancellation_category = $this->cancellationCategory;
            $order->cancel_media = $mediaPaths ?: null;
            $order->save();


            // Create Quality Control Issue
            try {
                $qcIssue = QualityControlIssue::create([
                    'order_id' => $order->id,
                    'user_id' => auth()->id(),
                    'issue_type' => 'cancellation',
                    'category' => $this->cancellationCategory ?: 'other',
                    'description' => 'Order cancelled by customer',
                    'reason' => $this->cancellationReason,
                    'images' => $mediaPaths,
                    'severity' => 'medium',
                    'status' => 'open'
                ]);
            } catch (Exception $e) {
            }

            // Refresh the orders data to show updated status
            $this->mount();

            $data['title'] = 'Order Cancelled Successfully';
            $data['type'] = 'success';
            $data['message'] = 'Your order #' . $order->id . ' has been cancelled and moved to the Cancelled Orders section.';

            // Reset form fields
            $this->reset(['cancellationReason', 'cancellationCategory', 'cancelMedia', 'cancel', 'cancelled']);

            // Dispatch event to refresh the page and switch to cancelled orders tab
            $this->dispatch('isRefresh');

            // Clean up modals to prevent conflicts
            $this->dispatch('toastr', data: ['type' => 'success', 'message' => 'Order cancelled successfully.']);

        } else {
            $data['title'] = 'Sorry';
            $data['type'] = 'error';
            $data['message'] = 'This order cannot be cancelled. Current status: ' . $order->order_status;
        }

        // Dispatch success message
        $this->dispatch('alert', alerts: [
            'title' => $data['title'],
            'type' => $data['type'],
            'message' => $data['message']
        ]);


        // Close modal and reset form
        $this->dispatch('closeModal');
        $this->showCancelModal = false;
        $this->reset(['cancellationReason', 'cancellationCategory', 'cancelMedia']);

        // Refresh page data and switch to cancelled orders tab
        if ($data['type'] === 'success') {
            // Refresh all order data
            $this->mount();

            $this->dispatch('cancellationSuccess', orderId: $order->id ?? $this->cancelled);
        }

        // TODO: Create ReturnRequest event for admin notifications
        // $adminId = User::whereHas('roles', function ($query) {
        //     $query->where('name', 'admin');
        // })->pluck('id')->first();
        // ReturnRequest::dispatch($order, $adminId);

        return;
    }


    public function openFeedbackModal($orderId)
    {
        $this->selectedOrderForFeedback = Order::find($orderId);
        $this->showFeedbackModal = true;

        // Use JavaScript to show the modal
        $this->dispatch('showFeedbackModal');
    }

    public function closeFeedbackModal()
    {
        $this->showFeedbackModal = false;
        $this->reset(['selectedOrderForFeedback', 'feedbackImages', 'feedbackComment', 'feedbackCategory']);

        // Use JavaScript to hide the modal
        $this->dispatch('hideFeedbackModal');
    }

    public function submitFeedback()
    {
        $this->validate([
            'feedbackComment' => 'required|min:10',
            'feedbackCategory' => 'required',
            'feedbackImages.*' => 'image|max:2048'
        ]);

        $order = $this->selectedOrderForFeedback;

        // Store uploaded images
        $imagePaths = [];
        if ($this->feedbackImages) {
            foreach ($this->feedbackImages as $image) {
                $imagePaths[] = $image->store('quality-feedback', 'public');
            }
        }

        // Create Quality Control Issue for feedback
        QualityControlIssue::create([
            'order_id' => $order->id,
            'user_id' => auth()->id(),
            'issue_type' => 'feedback',
            'category' => $this->feedbackCategory,
            'description' => 'Customer feedback on cancelled order',
            'reason' => $this->feedbackComment,
            'images' => $imagePaths,
            'severity' => 'medium',
            'status' => 'open'
        ]);

        // Update order with feedback information
        $order->update([
            'cancellation_reason' => $this->feedbackComment,
            'cancellation_category' => $this->feedbackCategory,
            'cancel_media' => $imagePaths ?: null
        ]);

        $this->closeFeedbackModal();

        $this->dispatch('alert', alerts: [
            'title' => 'Feedback Submitted',
            'type' => 'success',
            'message' => 'Your feedback has been submitted and will be reviewed by our quality control team.'
        ]);

        // Clean up any stuck modals
        $this->dispatch('cleanupModals');

        $this->dispatch('isRefresh');
    }

    public function toReceived($orderId)
    {
        $this->receive = Order::find($orderId);

        $this->received = $orderId;
    }


    #[On('handleClick')]
    public function rePurchaseOrder($orderId)
    {
        $order = Order::find($orderId);

        $data = [
            'title' => '',
            'type' => '',
            'message' => ''
        ];

        if (!$order) {
            $data['title'] = 'Sorry';
            $data['type'] = 'error';
            $data['message'] = 'The order you are trying to re-purchase does not exist.';
            $this->dispatch('alert', alerts: $data);
            return;
        }

        $product = Product::find($order->product_id);

        if (!$product) {
            $data['title'] = 'Sorry';
            $data['type'] = 'error';
            $data['message'] = 'The product you are trying to re-purchase does not exist.';
            $this->dispatch('alert', alerts: $data);
            return;
        }

        if ($product->product_status == 'Not Available') {
            $data['title'] = 'Sorry';
            $data['type'] = 'error';
            $data['message'] = 'The product you are trying to re-purchase is not available.';
            $this->dispatch('alert', alerts: $data);
            return;
        }

        $availableStock = $product->product_stock;

        if ($availableStock < $order->order_quantity) {
            $data['title'] = 'Sorry';
            $data['type'] = 'error';
            $data['message'] = 'The product you are trying to re-purchase is out of stock.';
            $this->dispatch('alert', alerts: $data);
            return;
        }

        // ✅ Reset and update order status
        $order->order_status = 'Pending';
        $order->created_at = now();
        $order->save();

        // ✅ Update product inventory
        $product->product_stock -= $order->order_quantity;
        $product->product_sold += $order->order_quantity;
        $product->save();

        // ✅ Send admin notification (new)
        app(\App\Services\NotificationService::class)->notifyProductSalesActivity(
            'repurchase',
            [
                'product' => $product->product_name ?? 'N/A',
                'amount' => $order->order_total_amount ?? 0,
                'customer_name' => auth()->user()->name,
                'order_id' => $order->id ?? null,
            ],
            "Customer " . auth()->user()->name . " repurchased {$product->product_name}."
        );

        $data['title'] = 'Congrats';
        $data['type'] = 'success';
        $data['message'] = 'You re-purchased your cancelled order successfully.';

        $this->dispatch('alert', alerts: $data);
        $this->dispatch('isRefresh');

        $adminId = User::whereHas('roles', function ($query) {
            $query->where('name', 'admin');
        })->pluck('id')->first();

        RepurchaseAndSubmitRating::dispatch($order, $adminId);
    }



    public function submitRating()
    {
        $received = Order::where('id', $this->received)->first();

        $product = Product::find($received->product_id);

        if ($received->order_status === 'Paid') {
            $this->dispatch('alert', alerts: [
                'title' => 'Sorry',
                'type' => 'info',
                'message' => "The order was already been paid"
            ]);
            $this->dispatch('closeModal');
            return;
        }

        if ($received->order_status === 'Complete') {
            $this->dispatch('alert', alerts: [
                'title' => 'Sorry',
                'type' => 'warning',
                'message' => "You can submit a rating at once"
            ]);
            $this->dispatch('closeModal');
            return;
        }

        if ($received->order_status === 'Cancelled') {
            $this->dispatch('alert', alerts: [
                'title' => 'Sorry',
                'type' => 'warning',
                'message' => "You can`t submit a rating on cancelled orders"
            ]);
            $this->dispatch('closeModal');
            return;
        }

        $this->validate([
            'product_rating' => 'required|numeric|min:1|max:5'
        ]);

        $product->product_rating = ($product->product_rating * $product->product_votes + $this->product_rating) / ($product->product_votes + 1);
        $product->product_votes += 1;
        $product->save();

        $received->user_rating = $this->product_rating;
        $received->order_status = 'Complete';
        $received->save();

        $newRating = $this->product_rating;
        $this->dispatch('alert', alerts: [
            'title' => 'Rating Submitted',
            'type' => 'success',
            'message' => "Thank you for rating us \"{$newRating}\" Star(s)."
        ]);
        $this->dispatch('closeModal');
        $this->dispatch('isRefresh');
        $adminId = User::whereHas('roles', function ($query) {
            $query->where('name', 'admin');
        })->pluck('id')->first();

        // event(new RepurchaseAndSubmitRating($received, $adminId));
        RepurchaseAndSubmitRating::dispatch($received, $adminId);
        return;
    }

    #[On('resetInputs')]
    public function resetInputs()
    {
        $this->product_rating = '';

        $this->resetValidation();
    }

    public function requestReturn($orderId)
    {
        $this->selectedOrderId = $orderId;
        $this->showReturnModal = true;
    }
    public function submitReturnRequest()
    {
        $this->validate([
            'returnReason' => 'required|min:10|max:500',
        ]);

        $order = Order::find($this->selectedOrderId);

        if ($order && $order->user_id === auth()->id()) {
            $order->update([
                'refund_status' => 'Pending',
                'refund_reason' => $this->returnReason,
                'refund_requested_at' => now(),
            ]);

            $this->dispatch('toastr', data: [
                'type' => 'success',
                'message' => 'Return/refund request submitted successfully!',
            ]);

            // Reset modal + data
            $this->reset(['returnReason', 'selectedOrderId', 'showReturnModal']);

            // Refresh orders list
            $this->mount();

            // Switch to refund tab automatically
            $this->dispatch('isRefresh');
            session()->flash('activeTab', 'refund');
        }
    }


    public function render()
    {
        // Don't reload data in render() method to avoid overriding mount() data
        // The data is already loaded in mount() and refreshed via isRefresh event
        return view('livewire.normal-view.orders.index');
    }
}
