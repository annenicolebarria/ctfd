<?php

namespace App\Livewire\Admin;

use App\Models\ProductionTicket;
use App\Models\Product;
use App\Models\ProductionTicketStep;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\JobOrder;

class ProductionTracker extends Component
{
    use WithPagination;

    public $perPage = 10;
    public $search = '';
    public $selectedTicket = null;
    public $showTicketModal = false;
    public $showStepModal = false;
    public $stepData = [];
    public $ticketData = [
        'total_rejects' => null,
        'teeth_to_stockroom' => null,
        'short' => null,
        'excess' => null,
        'taken' => null,
    ];
    public $operations = [
        'MODULATION',
        'CLEARING / SORTING',
        'GRINDING',
        'FIRST Q.C.',
        'SETTING ON CARRIERS',
        'FINAL Q.C.',
    ];
    public $showCreateTicketModal = false;

    public function render()
    {
        $tickets = ProductionTicket::with('product', 'steps')
            ->whereHas('product', function ($q) {
                $q->where('product_name', 'like', "%{$this->search}%");
            })
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        $products = Product::all();

        return view('livewire.admin.production-tracker', [
            'tickets' => $tickets,
            'products' => $products,
        ]);
    }

    public function showTicket($ticketId)
    {
        $this->selectedTicket = ProductionTicket::with('steps', 'product')->find($ticketId);
        if ($this->selectedTicket) {
            $this->ticketData['total_rejects'] = $this->selectedTicket->total_rejects;
            $this->ticketData['teeth_to_stockroom'] = $this->selectedTicket->teeth_to_stockroom;
            $this->ticketData['short'] = $this->selectedTicket->short;
            $this->ticketData['excess'] = $this->selectedTicket->excess;
            $this->ticketData['taken'] = $this->selectedTicket->taken;
        }
        $this->showTicketModal = true;
    }

    public function closeTicketModal()
    {
        $this->showTicketModal = false;
        $this->selectedTicket = null;
    }

    public function showStepModal($ticketId)
    {
        $this->ticketData['ticket_id'] = $ticketId;
        $this->showStepModal = true;
    }

    public function closeStepModal()
    {
        $this->showStepModal = false;
        $this->stepData = [];
    }

    public function saveStep()
    {
        $this->validate([
            'stepData.operation' => 'required|string',
            'stepData.good_pieces' => 'nullable|integer',
            'stepData.reject_pieces' => 'nullable|integer',
            'stepData.operator_name' => 'nullable|string',
            'stepData.date' => 'nullable|date',
            'stepData.remarks' => 'nullable|string',
        ]);

        ProductionTicketStep::create([
            'production_ticket_id' => $this->ticketData['ticket_id'],
            'operation' => $this->stepData['operation'],
            'good_pieces' => $this->stepData['good_pieces'] ?? 0,
            'reject_pieces' => $this->stepData['reject_pieces'] ?? 0,
            'operator_name' => $this->stepData['operator_name'] ?? '',
            'date' => $this->stepData['date'] ?? now(),
            'remarks' => $this->stepData['remarks'] ?? '',
        ]);

        $this->closeStepModal();
        $this->showTicket($this->ticketData['ticket_id']);
    }

    public function saveTicketSummary($ticketId)
    {
        $this->validate([
            'ticketData.total_rejects' => 'nullable|integer',
            'ticketData.teeth_to_stockroom' => 'nullable|integer',
            'ticketData.short' => 'nullable|integer',
            'ticketData.excess' => 'nullable|integer',
            'ticketData.taken' => 'nullable|integer',
        ]);

        $ticket = ProductionTicket::find($ticketId);

        if ($ticket) {
            $ticket->update([
                'total_rejects' => $this->ticketData['total_rejects'],
                'teeth_to_stockroom' => $this->ticketData['teeth_to_stockroom'],
                'short' => $this->ticketData['short'],
                'excess' => $this->ticketData['excess'],
                'taken' => $this->ticketData['taken'],
            ]);
            $this->showTicket($ticketId);
        }
    }

    public function showCreateTicketModal()
    {
        $this->resetTicketData();
        $this->showCreateTicketModal = true;
    }

    public function closeCreateTicketModal()
    {
        $this->showCreateTicketModal = false;
        $this->resetTicketData();
    }

    public function saveTicket()
    {
        $this->validate([
            'ticketData.product_id' => 'required|exists:products,id',
            'ticketData.shade' => 'nullable|string',
            'ticketData.mould_no' => 'nullable|string',
            'ticketData.order_qty' => 'nullable|integer',
            'ticketData.issued_by' => 'nullable|string',
            'ticketData.date_issued' => 'nullable|date',
            'ticketData.remarks' => 'nullable|string',
            'ticketData.total_rejects' => 'nullable|integer',
            'ticketData.teeth_to_stockroom' => 'nullable|integer',
            'ticketData.short' => 'nullable|integer',
            'ticketData.excess' => 'nullable|integer',
            'ticketData.taken' => 'nullable|integer',
        ]);

        // 1️⃣ Create the Production Ticket
        $ticket = ProductionTicket::create([
            'product_id' => $this->ticketData['product_id'],
            'shade' => $this->ticketData['shade'],
            'mould_no' => $this->ticketData['mould_no'],
            'order_qty' => $this->ticketData['order_qty'],
            'issued_by' => $this->ticketData['issued_by'],
            'date_issued' => $this->ticketData['date_issued'],
            'remarks' => $this->ticketData['remarks'],
            'total_rejects' => $this->ticketData['total_rejects'],
            'teeth_to_stockroom' => $this->ticketData['teeth_to_stockroom'],
            'short' => $this->ticketData['short'],
            'excess' => $this->ticketData['excess'],
            'taken' => $this->ticketData['taken'],
        ]);

        // 2️⃣ Automatically create a Job Order linked to it
        JobOrder::create([
            'production_ticket_id' => $ticket->id,
            'status' => 'pending',
            'priority' => 'medium',
            'due_date' => now()->addDays(7), // default due date
        ]);

        // 3️⃣ Redirect directly to job orders page
        return redirect()->to('/admin/job-orders');
    }


    private function resetTicketData()
    {
        $this->ticketData = [
            'product_id' => null,
            'shade' => null,
            'mould_no' => null,
            'order_qty' => null,
            'issued_by' => null,
            'date_issued' => null,
            'remarks' => null,
            'total_rejects' => null,
            'teeth_to_stockroom' => null,
            'short' => null,
            'excess' => null,
            'taken' => null,
        ];
    }
}
