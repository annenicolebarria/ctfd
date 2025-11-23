<?php

namespace App\Livewire\Admin\Returns;

use App\Models\Order;
use App\Services\NotificationService;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;

class Index extends Component
{
    use WithPagination;

    #[Title('Return Requests')]

    public $perPage = 10;
    public $search = '';
    public $filterStatus = 'All';
    public $sortBy = 'return_requested_at';
    public $sortDirection = 'desc';
    public $selectedOrder;
    public $processingNote;
    public $showProcessModal = false;

    public function mount()
    {
        \Log::info('=== RETURNS COMPONENT MOUNTED ===');
        \Log::info('Component class: ' . get_class($this));
        \Log::info('User authenticated: ' . (auth()->check() ? 'Yes' : 'No'));
        \Log::info('User: ' . (auth()->user() ? auth()->user()->name : 'Not authenticated'));
        $this->selectedOrder = null;
    }


    public function processReturn($orderId)
    {
        try {
            $this->selectedOrder = Order::with(['user', 'product'])->find($orderId);
            
            if (!$this->selectedOrder) {
                session()->flash('error', 'Order not found.');
                return;
            }
            
            $this->showProcessModal = true;
            $this->processingNote = '';
            
            // Send notification for return processing
            $notificationService = app(NotificationService::class);
            $notificationService->notifyReturnRequest($this->selectedOrder, 'processing', 'Return request is being processed', [
                'processed_by' => auth()->user()->name,
                'processed_at' => now()->toISOString()
            ]);
            
            session()->flash('success', 'Processing return for order: ' . $this->selectedOrder->transaction_code);
            
        } catch (\Exception $e) {
            session()->flash('error', 'Error processing return: ' . $e->getMessage());
        }
    }


    // Add event listener for custom events
    protected $listeners = ['process-return' => 'processReturn'];

    public function testProcessReturn()
    {
        \Log::info('=== TEST PROCESS RETURN METHOD CALLED ===');
        $this->dispatch('toastr', data: [
            'type' => 'success',
            'message' => 'Livewire is working! Test successful.'
        ]);
    }

    public function forceOpenModal()
    {
        \Log::info('=== FORCE OPEN MODAL CALLED ===');
        $this->showProcessModal = true;
        $this->selectedOrder = Order::first();
        
        \Log::info('Modal state set to true');
        \Log::info('Selected order set to: ' . ($this->selectedOrder ? $this->selectedOrder->transaction_code : 'null'));
        
        $this->dispatch('toastr', data: [
            'type' => 'success',
            'message' => 'Modal forced open'
        ]);
    }

    public function testProcessReturnWithId($orderId = 14)
    {
        \Log::info('=== TEST PROCESS RETURN WITH ID CALLED ===');
        \Log::info('Testing with Order ID: ' . $orderId);
        
        $this->dispatch('toastr', data: [
            'type' => 'info',
            'message' => 'Testing Process Return with ID: ' . $orderId
        ]);
        
        // Call the actual processReturn method
        $this->processReturn($orderId);
    }


    public function approveReturn()
    {
        $this->validate([
            'processingNote' => 'required|min:10|max:500'
        ]);

        if (!$this->selectedOrder) {
            session()->flash('error', 'No order selected for processing');
            return;
        }

        try {
            $this->selectedOrder->update([
                'return_status' => 'Approved',
                'return_processed_at' => now(),
                'return_processed_by' => auth()->user()->name,
                'return_processing_note' => $this->processingNote
            ]);

            // Update product stock
            $product = $this->selectedOrder->product;
            $product->product_stock += $this->selectedOrder->order_quantity;
            $product->save();

            session()->flash('success', 'Return request approved successfully');
            $this->reset(['selectedOrder', 'processingNote', 'showProcessModal']);
            
        } catch (\Exception $e) {
            session()->flash('error', 'Error approving return: ' . $e->getMessage());
        }
    }

    public function rejectReturn()
    {
        $this->validate([
            'processingNote' => 'required|min:10|max:500'
        ]);

        if (!$this->selectedOrder) {
            session()->flash('error', 'No order selected for processing');
            return;
        }

        try {
            $this->selectedOrder->update([
                'return_status' => 'Rejected',
                'return_processed_at' => now(),
                'return_processed_by' => auth()->user()->name,
                'return_processing_note' => $this->processingNote
            ]);

            session()->flash('success', 'Return request rejected');
            $this->reset(['selectedOrder', 'processingNote', 'showProcessModal']);
            
        } catch (\Exception $e) {
            session()->flash('error', 'Error rejecting return: ' . $e->getMessage());
        }
    }

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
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

        $returns = $query->orderBy($this->sortBy, $this->sortDirection)
            ->paginate($this->perPage);

        // Enhanced Debug: Log detailed returns data
        \Log::info('=== RENDER METHOD CALLED ===');
        \Log::info('Filter Status: ' . $this->filterStatus);
        \Log::info('Search Term: ' . $this->search);
        \Log::info('Returns total: ' . $returns->total());
        \Log::info('Returns count: ' . $returns->count());
        \Log::info('Returns items:');
        
        foreach ($returns as $index => $return) {
            \Log::info("Item {$index}: ID={$return->id}, Status={$return->return_status}, Code={$return->transaction_code}, User={$return->user->name}");
        }

        return view('livewire.admin.returns.index', [
            'returns' => $returns
        ]);
    }
} 