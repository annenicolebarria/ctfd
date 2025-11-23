<?php

namespace App\Livewire\Admin\JobOrders;

use App\Models\JobOrder;
use App\Models\Product;
use App\Models\WorkTicket;
use App\Services\NotificationService;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Str;

class Index extends Component
{
    use WithPagination;

    public $showCreateModal = false;
    public $showViewModal = false;
    public $selectedJobOrder = null;

    // Form fields
    public $customer_name;
    public $priority = 'medium';
    public $due_date;
    public $description;
    public $items = [];

    // New fields for production ticket
    public $product, $shade, $issued_by, $date_issued, $job_order_number;
    public $dentin_cn, $hals_cn, $schn_cn, $annealing_date, $annealing_time, $remarks;
    public $po_box_no, $sw_on;
    public $orderDetails = [];
    // Process sections
    public $stockroom_foreman, $stockroom_jo, $stockroom_set, $stockroom_date, $stockroom_mould;
    public $finalqc_foreman, $finalqc_jo, $finalqc_set, $finalqc_date, $finalqc_mould;
    public $finishing_foreman, $finishing_jo, $finishing_set, $finishing_date, $finishing_mould;
    public $teethprep_foreman, $teethprep_jo, $teethprep_set, $teethprep_date, $teethprep_mould;
    public $modulation_foreman, $modulation_jo, $modulation_set, $modulation_date, $modulation_mould;

    protected $rules = [
        'product' => 'required|string|max:255',
        'shade' => 'required|string|max:255',
        'issued_by' => 'required|string|max:255',
        'date_issued' => 'required|date',
        'dentin_cn' => 'required|string|max:255',
        'hals_cn' => 'required|string|max:255',
        'schn_cn' => 'required|string|max:255',
        'annealing_date' => 'required|date',
        'annealing_time' => 'required|string|max:255',
        'remarks' => 'nullable|string',
        'po_box_no' => 'required|string|max:255',
        'sw_on' => 'required|string|max:255',
    ];

    public function mount()
    {
        $this->job_order_number = 'JO-' . date('Ymd') . '-' . strtoupper(Str::random(6));
        $this->date_issued = now()->format('Y-m-d');
        $this->annealing_date = now()->format('Y-m-d');
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showCreateModal = true;
    }

    public function closeCreateModal()
    {
        $this->showCreateModal = false;
        $this->resetForm();
    }

    public function openViewModal($jobOrderId)
    {
        $this->selectedJobOrder = JobOrder::with(['items.product', 'creator'])->findOrFail($jobOrderId);
        $this->showViewModal = true;
    }

    public function closeViewModal()
    {
        $this->showViewModal = false;
        $this->selectedJobOrder = null;
    }

    public function resetForm()
    {
        $this->customer_name = '';
        $this->priority = 'medium';
        $this->due_date = '';
        $this->description = '';
        $this->items = [];
        $this->product = '';
        $this->shade = '';
        $this->issued_by = '';
        $this->date_issued = now()->format('Y-m-d');
        $this->dentin_cn = '';
        $this->hals_cn = '';
        $this->schn_cn = '';
        $this->annealing_date = now()->format('Y-m-d');
        $this->annealing_time = '';
        $this->remarks = '';
        $this->po_box_no = '';
        $this->sw_on = '';
        $this->orderDetails = [];
        $this->resetProcessFields();
    }

    public function resetProcessFields()
    {
        $this->stockroom_foreman = '';
        $this->stockroom_jo = '';
        $this->stockroom_set = '';
        $this->stockroom_date = '';
        $this->stockroom_mould = '';
        $this->finalqc_foreman = '';
        $this->finalqc_jo = '';
        $this->finalqc_set = '';
        $this->finalqc_date = '';
        $this->finalqc_mould = '';
        $this->finishing_foreman = '';
        $this->finishing_jo = '';
        $this->finishing_set = '';
        $this->finishing_date = '';
        $this->finishing_mould = '';
        $this->teethprep_foreman = '';
        $this->teethprep_jo = '';
        $this->teethprep_set = '';
        $this->teethprep_date = '';
        $this->teethprep_mould = '';
        $this->modulation_foreman = '';
        $this->modulation_jo = '';
        $this->modulation_set = '';
        $this->modulation_date = '';
        $this->modulation_mould = '';
    }

    public function addOrderDetail()
    {
        $this->orderDetails[] = [
            'product' => '',
            'quantity' => 1,
            'description' => ''
        ];
    }

    public function removeOrderDetail($index)
    {
        unset($this->orderDetails[$index]);
        $this->orderDetails = array_values($this->orderDetails);
    }

    public function createJobOrder()
    {
        $this->validate();

        $jobOrder = JobOrder::create([
            'product' => $this->product,
            'shade' => $this->shade,
            'issued_by' => $this->issued_by,
            'date_issued' => $this->date_issued,
            'dentin_cn' => $this->dentin_cn,
            'hals_cn' => $this->hals_cn,
            'schn_cn' => $this->schn_cn,
            'annealing_date' => $this->annealing_date,
            'annealing_time' => $this->annealing_time,
            'remarks' => $this->remarks,
            'po_box_no' => $this->po_box_no,
            'sw_on' => $this->sw_on,
            'order_details' => $this->orderDetails,
            'stockroom_foreman' => $this->stockroom_foreman,
            'stockroom_jo' => $this->stockroom_jo,
            'stockroom_set' => $this->stockroom_set,
            'stockroom_date' => $this->stockroom_date,
            'stockroom_mould' => $this->stockroom_mould,
            'final_qc_foreman' => $this->finalqc_foreman,
            'final_qc_jo' => $this->finalqc_jo,
            'final_qc_set' => $this->finalqc_set,
            'final_qc_date' => $this->finalqc_date,
            'final_qc_mould' => $this->finalqc_mould,
            'finishing_foreman' => $this->finishing_foreman,
            'finishing_jo' => $this->finishing_jo,
            'finishing_set' => $this->finishing_set,
            'finishing_date' => $this->finishing_date,
            'finishing_mould' => $this->finishing_mould,
            'teeth_prep_foreman' => $this->teethprep_foreman,
            'teeth_prep_jo' => $this->teethprep_jo,
            'teeth_prep_set' => $this->teethprep_set,
            'teeth_prep_date' => $this->teethprep_date,
            'teeth_prep_mould' => $this->teethprep_mould,
            'modulation_foreman' => $this->modulation_foreman,
            'modulation_jo' => $this->modulation_jo,
            'modulation_set' => $this->modulation_set,
            'modulation_date' => $this->modulation_date,
            'modulation_mould' => $this->modulation_mould,
            'order_reference' => $this->job_order_number,
            'customer_name' => 'Production Ticket',
            'status' => 'pending',
            'priority' => 'medium',
            'due_date' => now()->addDays(7),
            'description' => 'Production ticket for ' . $this->product,
            'total_items' => count($this->orderDetails),
            'created_by' => auth()->id(),
        ]);

        // Send notification for new job order
        $notificationService = app(NotificationService::class);
        $notificationService->notifyJobOrderProgress($jobOrder, 'pending', 'New job order has been created', [
            'created_by' => auth()->user()->name,
            'created_at' => now()->toISOString()
        ]);

        $this->dispatch('alert', [
            'type' => 'success',
            'title' => 'Success',
            'message' => 'Production ticket created successfully!'
        ]);

        $this->closeCreateModal();
    }

    public function getProducts()
    {
        return Product::all();
    }

    public function updateJobOrderStatus($jobOrderId, $status, $message = null)
    {
        $jobOrder = JobOrder::findOrFail($jobOrderId);
        $oldStatus = $jobOrder->status;
        
        $jobOrder->update(['status' => $status]);
        
        // Send notification for job order status change
        $notificationService = app(NotificationService::class);
        $notificationService->notifyJobOrderProgress($jobOrder, $status, $message, [
            'old_status' => $oldStatus,
            'changed_by' => auth()->user()->name,
            'changed_at' => now()->toISOString()
        ]);
        
        $this->dispatch('alert', [
            'type' => 'success',
            'title' => 'Success',
            'message' => $message ?: "Job order status updated to {$status}"
        ]);
    }

    public function markAsInProgress($jobOrderId)
    {
        try {
            \Log::info("Starting markAsInProgress for job order: " . $jobOrderId);
            
            $jobOrder = JobOrder::findOrFail($jobOrderId);
            $oldStatus = $jobOrder->status;
            
            \Log::info("Found job order: " . $jobOrder->id . " with status: " . $oldStatus);
            
            // Update the status
            $jobOrder->update(['status' => 'in_progress']);
            
            \Log::info("Updated job order status to in_progress");
            
            // Send notification
            try {
                $notificationService = app(NotificationService::class);
                $notificationService->notifyJobOrderProgress($jobOrder, 'in_progress', 'Job order is now in progress', [
                    'old_status' => $oldStatus,
                    'changed_by' => auth()->user()->name,
                    'changed_at' => now()->toISOString()
                ]);
                \Log::info("Notification sent successfully");
            } catch (\Exception $notificationError) {
                \Log::error("Notification failed: " . $notificationError->getMessage());
                // Don't fail the whole operation if notification fails
            }
            
            $this->dispatch('alert', [
                'type' => 'success',
                'title' => 'Success',
                'message' => 'Job order is now in progress!'
            ]);
            
            // Refresh the component to show updated status
            $this->dispatch('$refresh');
            
            \Log::info("markAsInProgress completed successfully");
            
        } catch (\Exception $e) {
            \Log::error("markAsInProgress failed: " . $e->getMessage());
            $this->dispatch('alert', [
                'type' => 'error',
                'title' => 'Error',
                'message' => 'Failed to update job order status: ' . $e->getMessage()
            ]);
        }
    }

    public function markAsCompleted($jobOrderId)
    {
        try {
            $jobOrder = JobOrder::findOrFail($jobOrderId);
            $oldStatus = $jobOrder->status;
            
            // Update the status
            $jobOrder->update(['status' => 'completed']);
            
            // Send notification
            $notificationService = app(NotificationService::class);
            $notificationService->notifyJobOrderProgress($jobOrder, 'completed', 'Job order has been completed', [
                'old_status' => $oldStatus,
                'changed_by' => auth()->user()->name,
                'changed_at' => now()->toISOString()
            ]);
            
            $this->dispatch('alert', [
                'type' => 'success',
                'title' => 'Success',
                'message' => 'Job order has been completed!'
            ]);
            
            // Refresh the component to show updated status
            $this->dispatch('$refresh');
            
        } catch (\Exception $e) {
            $this->dispatch('alert', [
                'type' => 'error',
                'title' => 'Error',
                'message' => 'Failed to update job order status: ' . $e->getMessage()
            ]);
        }
    }

    public function markAsCancelled($jobOrderId)
    {
        try {
            $jobOrder = JobOrder::findOrFail($jobOrderId);
            $oldStatus = $jobOrder->status;
            
            // Update the status
            $jobOrder->update(['status' => 'cancelled']);
            
            // Send notification
            $notificationService = app(NotificationService::class);
            $notificationService->notifyJobOrderProgress($jobOrder, 'cancelled', 'Job order has been cancelled', [
                'old_status' => $oldStatus,
                'changed_by' => auth()->user()->name,
                'changed_at' => now()->toISOString()
            ]);
            
            $this->dispatch('alert', [
                'type' => 'success',
                'title' => 'Success',
                'message' => 'Job order has been cancelled!'
            ]);
            
            // Refresh the component to show updated status
            $this->dispatch('$refresh');
            
        } catch (\Exception $e) {
            $this->dispatch('alert', [
                'type' => 'error',
                'title' => 'Error',
                'message' => 'Failed to update job order status: ' . $e->getMessage()
            ]);
        }
    }

    public function render()
    {
        $jobOrders = JobOrder::with(['items', 'creator'])
            ->latest()
            ->paginate(10);

        return view('livewire.admin.job-orders.index', [
            'jobOrders' => $jobOrders
        ]);
    }
}
