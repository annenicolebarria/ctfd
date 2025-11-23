<?php

namespace App\Livewire\Admin\Returns;

use App\Models\Order;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Mail;
use App\Mail\RefundStatusChangedMail;

class Index extends Component
{
    use WithPagination;

    public $perPage = 10;
    public $search = '';
    public $filterStatus = 'All';
    public $sortBy = 'return_requested_at';
    public $sortDirection = 'desc';
    public $showProcessModal = false;
    public $selectedOrder = null;
    public $processingNote = '';

    public function processReturn($orderId)
    {
        $this->selectedOrder = Order::with(['user', 'product'])->find($orderId);

        if (!$this->selectedOrder) {
            session()->flash('error', 'Order not found.');
            return;
        }

        $this->showProcessModal = true;
        $this->processingNote = '';

        session()->flash('success', 'Processing return for order: ' . $this->selectedOrder->transaction_code);
    }

    public function approveReturn()
    {
        if (!$this->selectedOrder) {
            session()->flash('error', 'No order selected.');
            return;
        }

        $oldStatus = $this->selectedOrder->refund_status;
        $newStatus = 'Approved';

        $this->selectedOrder->update([
            'return_status' => $newStatus,
            'refund_status' => $newStatus,
            'return_processed_at' => now(),
        ]);

        // ✅ Send email notification
        Mail::to($this->selectedOrder->user->email)
            ->send(new RefundStatusChangedMail($this->selectedOrder, $oldStatus, $newStatus));

        $this->showProcessModal = false;
        session()->flash('success', 'Return approved successfully and email sent.');
    }

    public function rejectReturn()
    {
        if (!$this->selectedOrder) {
            session()->flash('error', 'No order selected.');
            return;
        }

        $oldStatus = $this->selectedOrder->refund_status;
        $newStatus = 'Rejected';

        $this->selectedOrder->update([
            'return_status' => $newStatus,
            'refund_status' => $newStatus,
            'return_processed_at' => now(),
        ]);

        // ✅ Send email notification
        Mail::to($this->selectedOrder->user->email)
            ->send(new RefundStatusChangedMail($this->selectedOrder, $oldStatus, $newStatus));

        $this->showProcessModal = false;
        session()->flash('error', 'Return rejected and email sent.');
    }

    public function render()
    {
        $query = Order::query()
            ->whereNotNull('return_status')
            ->with(['user', 'product'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('transaction_code', 'like', '%' . $this->search . '%')
                        ->orWhereHas('user', function ($q) {
                            $q->where('name', 'like', '%' . $this->search . '%');
                        })
                        ->orWhereHas('product', function ($q) {
                            $q->where('product_name', 'like', '%' . $this->search . '%');
                        });
                });
            })
            ->when($this->filterStatus !== 'All', function ($query) {
                $query->where('return_status', $this->filterStatus);
            });

        $returns = $query
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.admin.returns.index', [
            'returns' => $returns,
        ]);
    }
}
