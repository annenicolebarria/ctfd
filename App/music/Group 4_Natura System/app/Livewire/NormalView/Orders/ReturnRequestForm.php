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
            'returnReason' => 'required|min:10|max:500',
            'returnMedia.*' => 'file|mimes:jpg,jpeg,png,gif,mp4,mov,avi,webm|max:20480', // 20MB max per file
        ], [
            'returnReason.required' => 'The return reason field is required.',
            'returnReason.min' => 'The return reason must be at least 10 characters.',
            'returnReason.max' => 'The return reason may not be greater than 500 characters.',
            'returnMedia.*.file' => 'The uploaded file must be a valid file.',
            'returnMedia.*.mimes' => 'The uploaded file must be a file of type: jpg, jpeg, png, gif, mp4, mov, avi, webm.',
            'returnMedia.*.max' => 'The uploaded file may not be greater than 20MB.'
        ]);

        try {
            $mediaPaths = [];
            if ($this->returnMedia) {
                foreach ($this->returnMedia as $media) {
                    $filename = uniqid() . '_' . $media->getClientOriginalName();
                    $path = $media->storeAs('returns', $filename, 'public');
                    if (!$path) {
                        throw new \Exception('Failed to store media file: ' . $filename);
                    }
                    $mediaPaths[] = $path;
                }
            }

            $result = $this->order->update([
                'order_status' => 'Cancelled',
                'return_status' => 'Pending',
                'return_reason' => $this->returnReason,
                'return_requested_at' => now(),
                'return_media' => $mediaPaths ? $mediaPaths : null,
            ]);

            if (!$result) {
                throw new \Exception('Failed to update order with return request');
            }

            // Create Quality Control Issue
            try {
                QualityControlIssue::create([
                    'order_id' => $this->order->id,
                    'user_id' => auth()->id(),
                    'issue_type' => 'return_request',
                    'category' => 'other',
                    'description' => 'Return request submitted by customer',
                    'reason' => $this->returnReason,
                    'images' => $mediaPaths,
                    'severity' => 'medium',
                    'status' => 'open'
                ]);
            } catch (\Exception $e) {
                Log::error('Failed to create quality control issue for return request', [
                    'order_id' => $this->order->id,
                    'error' => $e->getMessage()
                ]);
            }

            Log::info('Return request submitted successfully', [
                'order_id' => $this->order->id,
                'media_paths' => $mediaPaths
            ]);

            session()->flash('success', 'Return/refund request submitted successfully.');
            return redirect()->route('orders');
        } catch (\Exception $e) {
            Log::error('Error submitting return request', [
                'order_id' => $this->order->id,
                'error' => $e->getMessage()
            ]);
            
            session()->flash('error', 'Failed to submit return request. Please try again.');
            return null;
        }
    }

    public function render()
    {
        return view('livewire.normal-view.orders.return-request-form');
    }
} 