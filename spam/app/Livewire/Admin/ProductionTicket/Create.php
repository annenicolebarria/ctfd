<?php

namespace App\Livewire\Admin\ProductionTicket;

use App\Models\JobOrder;
use App\Models\Product;
use Livewire\Component;
use Illuminate\Support\Str;

class Create extends Component
{
    public $jobOrder;
    public $product, $shade, $issued_by, $date_issued, $job_order_number;
    public $dentin_cn, $hals_cn, $schn_cn, $annealing_date, $annealing_time, $remarks;
    public $po_box_no, $sw_on;
    public $orderDetails = [];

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

    public function mount($jobOrder = null)
    {
        $this->jobOrder = $jobOrder;
        if ($jobOrder) {
            $jobOrderModel = \App\Models\JobOrder::findOrFail($jobOrder);
            $this->product = $jobOrderModel->product;
            $this->shade = $jobOrderModel->shade;
            $this->issued_by = $jobOrderModel->issued_by;
            $this->date_issued = $jobOrderModel->date_issued;
            $this->dentin_cn = $jobOrderModel->dentin_cn;
            $this->hals_cn = $jobOrderModel->hals_cn;
            $this->schn_cn = $jobOrderModel->schn_cn;
            $this->annealing_date = $jobOrderModel->annealing_date;
            $this->annealing_time = $jobOrderModel->annealing_time;
            $this->remarks = $jobOrderModel->remarks;
            $this->po_box_no = $jobOrderModel->po_box_no;
            $this->sw_on = $jobOrderModel->sw_on;
            $this->orderDetails = $jobOrderModel->order_details ?? [];
        } else {
            $this->job_order_number = 'JO-' . date('Ymd') . '-' . strtoupper(Str::random(6));
            $this->date_issued = now()->format('Y-m-d');
            $this->annealing_date = now()->format('Y-m-d');
        }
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
        try {
            $this->validate([
                'product' => 'required',
                'shade' => 'required',
                'issued_by' => 'required',
                'date_issued' => 'required',
                'dentin_cn' => 'required',
                'hals_cn' => 'required',
                'schn_cn' => 'required',
                'annealing_date' => 'required',
                'annealing_time' => 'required',
                'po_box_no' => 'required',
                'sw_on' => 'required',
            ]);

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
            'order_reference' => $this->job_order_number ?? 'JO-' . date('Ymd') . '-' . strtoupper(Str::random(6)),
            'customer_name' => 'Production Ticket',
            'status' => 'pending',
            'priority' => 'medium',
            'due_date' => now()->addDays(7),
            'description' => 'Production ticket for ' . $this->product,
            'total_items' => count($this->orderDetails),
            'created_by' => auth()->id() ?? 1,
        ]);

        $this->dispatch('alert', [
            'type' => 'success',
            'title' => 'Success',
            'message' => 'Production ticket created successfully!'
        ]);

            // Reset form after successful creation
            $this->reset(['product', 'shade', 'issued_by', 'date_issued', 'dentin_cn', 'hals_cn', 'schn_cn', 'annealing_date', 'annealing_time', 'remarks', 'po_box_no', 'sw_on', 'orderDetails']);
            $this->job_order_number = 'JO-' . date('Ymd') . '-' . strtoupper(Str::random(6));
            $this->date_issued = now()->format('Y-m-d');
            $this->annealing_date = now()->format('Y-m-d');
        } catch (\Exception $e) {
            $this->dispatch('alert', [
                'type' => 'error',
                'title' => 'Error',
                'message' => 'An error occurred while creating the production ticket: ' . $e->getMessage()
            ]);
        }
    }

    public function updateJobOrder()
    {
        $this->validate([
            'product' => 'required',
            'shade' => 'required',
            'issued_by' => 'required',
            'date_issued' => 'required',
            'dentin_cn' => 'required',
            'hals_cn' => 'required',
            'schn_cn' => 'required',
            'annealing_date' => 'required',
            'annealing_time' => 'required',
            'po_box_no' => 'required',
            'sw_on' => 'required',
        ]);

        $jobOrder = JobOrder::findOrFail($this->jobOrder);
        $jobOrder->update([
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
        ]);

        $this->dispatch('alert', [
            'type' => 'success',
            'title' => 'Success',
            'message' => 'Production ticket updated successfully!'
        ]);

        return redirect()->route('admin.job-orders');
    }

    public function getProducts()
    {
        try {
            return Product::all() ?? collect();
        } catch (\Exception $e) {
            return collect();
        }
    }

    public function render()
    {
        return view('livewire.admin.production-ticket.create', [
            'products' => $this->getProducts()
        ]);
    }
}
