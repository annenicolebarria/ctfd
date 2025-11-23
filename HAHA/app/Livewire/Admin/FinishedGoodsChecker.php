<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Order;
use App\Models\ProductionSummary;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Attributes\On;

class FinishedGoodsChecker extends Component
{
    public $orders = [];
    public $selectedOrders = [];
    public $selectAll = false;
    public $showHistory = false;

    // 🔍 Filters
    public $filterType = 'All Orders';
    public $dateFrom;
    public $dateTo;
    public $search = '';

    protected $listeners = [
        'generatePackingList' => 'generatePackingList',
        'confirmReject' => 'rejectOrder',
    ];

    public function mount()
    {
        $this->loadOrders();
    }

    /**
     * Load pending orders (exclude cancelled)
     */
    public function loadOrders()
    {
        $this->orders = Order::with('product')
            ->where('order_status', 'Processing Order')
            ->whereNotIn('order_status', ['Cancelled'])
            ->when($this->search, function ($query) {
                $query->where('transaction_code', 'like', '%' . $this->search . '%')
                    ->orWhereHas('product', function ($q) {
                        $q->where('product_name', 'like', '%' . $this->search . '%');
                    });
            })
            ->when($this->dateFrom && $this->dateTo, function ($query) {
                $query->whereBetween('created_at', [$this->dateFrom, $this->dateTo]);
            })
            ->latest()
            ->get();
    }

    /**
     * Load completed (Ready for Packaging) orders
     */
    public function loadHistory()
    {
        $this->orders = Order::with('product')
            ->where('order_status', 'Ready for Packaging')
            ->when($this->search, function ($query) {
                $query->where('transaction_code', 'like', '%' . $this->search . '%')
                    ->orWhereHas('product', function ($q) {
                        $q->where('product_name', 'like', '%' . $this->search . '%');
                    });
            })
            ->when($this->dateFrom && $this->dateTo, function ($query) {
                $query->whereBetween('updated_at', [$this->dateFrom, $this->dateTo]);
            })
            ->latest()
            ->get();
    }

    /**
     * Reactively reload data when filters change
     */
    public function updated($field)
    {
        if (in_array($field, ['filterType', 'dateFrom', 'dateTo', 'search'])) {
            $this->showHistory ? $this->loadHistory() : $this->loadOrders();
        }
    }

    public function openHistory()
    {
        $this->showHistory = true;
        $this->loadHistory();
    }

    public function backToPending()
    {
        $this->showHistory = false;
        $this->loadOrders();
    }

    /**
     * Toggle select all checkboxes
     */
    public function toggleSelectAll()
    {
        $this->selectedOrders = $this->selectAll
            ? $this->orders->pluck('id')->toArray()
            : [];
    }

    /**
     * Verify single order
     */
    public function verifyOrder($orderId)
    {
        $this->selectedOrders = [$orderId];
        $this->dispatch('showCheckingAlert');
    }

    /**
     * Show reject confirmation popup
     */
    public function confirmReject($orderId)
    {
        $this->dispatch('showRejectAlert', orderId: $orderId);
    }

    /**
     * Handle rejection (cancel order)
     */
    #[On('confirmReject')]
    public function rejectOrder($orderId)
    {
        $order = Order::with('user', 'product')->find($orderId);
        if (!$order)
            return;

        // ✅ Update order to cancelled
        $order->update([
            'order_status' => 'Cancelled',
            'updated_at' => now(),
        ]);

        // ✅ Record in Production Summary
        ProductionSummary::create([
            'name' => $order->product->product_name ?? 'Unnamed Product',
            'category' => 'Finished Product',
            'status' => 'cancelled',
            'unit' => $order->product->unit ?? '',
            'stock' => $order->product->stock ?? 0,
            'completed_at' => now(),
            'source_type' => 'Finished Goods Checker (Cancelled)',
            'source_id' => $order->id,
        ]);

        // Optional: notification skipped (OrderNotification model not found)



        // ✅ Refresh list
        $this->loadOrders();

        // ✅ Feedback alert
        $this->dispatch('alert', [
            'type' => 'error',
            'message' => 'Order has been cancelled successfully.'
        ]);
    }

    /**
     * Generate packing list
     */
    public function generatePackingList()
    {
        $orders = Order::with('product')
            ->whereIn('id', $this->selectedOrders)
            ->get();

        foreach ($orders as $order) {
            $order->update(['order_status' => 'Ready for Packaging']);

            ProductionSummary::create([
                'name' => $order->product->product_name ?? 'Unnamed Product',
                'category' => 'Finished Product',
                'status' => 'in_stock',
                'unit' => $order->product->unit ?? '',
                'stock' => $order->product->stock ?? 0,
                'completed_at' => now(),
                'source_type' => 'Finished Goods Checker',
                'source_id' => $order->id,
            ]);
        }

        $pdf = Pdf::loadView('exports.packing-list', ['orders' => $orders]);

        $this->loadOrders();

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->stream();
        }, 'packing_list.pdf');
    }

    public function exportSinglePdf($orderId)
    {
        $order = Order::with('product')->findOrFail($orderId);
        $pdf = Pdf::loadView('exports.single-packing-list', ['order' => $order]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->stream();
        }, 'packing_list_' . $order->transaction_code . '.pdf');
    }

    public function exportSelected()
    {
        if (empty($this->selectedOrders))
            return;

        $orders = Order::with('product')
            ->whereIn('id', $this->selectedOrders)
            ->get();

        $pdf = Pdf::loadView('exports.multi-packing-list', ['orders' => $orders]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->stream();
        }, 'selected_packing_list.pdf');
    }

    public function render()
    {
        return view('livewire.admin.finished-goods-checker');
    }
}
