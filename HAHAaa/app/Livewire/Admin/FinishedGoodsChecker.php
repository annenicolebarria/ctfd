<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Order;
use App\Models\ProductionSummary;
use Barryvdh\DomPDF\Facade\Pdf;

class FinishedGoodsChecker extends Component
{
    public $orders = [];
    public $selectedOrders = [];
    public $selectAll = false;
    public $showHistory = false;

    // 🔍 Filter and search fields
    public $filterType = 'All Orders';
    public $dateFrom;
    public $dateTo;
    public $search = '';

    protected $listeners = ['generatePackingList' => 'generatePackingList'];

    public function mount()
    {
        $this->loadOrders();
    }

    /**
     * Load pending orders
     */
    public function loadOrders()
    {
        $this->orders = Order::with('product')
            ->where('order_status', 'Processing Order')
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
     * Load completed (ready) orders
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
     * Toggle all checkboxes on/off
     */
    public function toggleSelectAll()
    {
        if ($this->selectAll) {
            $this->selectedOrders = $this->orders->pluck('id')->toArray();
        } else {
            $this->selectedOrders = [];
        }
    }

    /**
     * Verify a single order
     */
    public function verifyOrder($orderId)
    {
        $this->selectedOrders = [$orderId];
        $this->dispatch('showCheckingAlert');
    }

    /**
     * Generate and mark selected orders as "Ready for Packaging"
     */
    public function generatePackingList()
    {
        $orders = Order::with('product')
            ->whereIn('id', $this->selectedOrders)
            ->get();

        foreach ($orders as $order) {
            // ✅ Update order status
            $order->update([
                'order_status' => 'Ready for Packaging'
            ]);

            // ✅ Add to Production Summary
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

        // ✅ Generate PDF
        $pdf = Pdf::loadView('exports.packing-list', ['orders' => $orders]);

        // ✅ Reload table
        $this->loadOrders();

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->stream();
        }, 'packing_list.pdf');
    }

    /**
     * Export a single order PDF
     */
    public function exportSinglePdf($orderId)
    {
        $order = Order::with('product')->findOrFail($orderId);

        $pdf = Pdf::loadView('exports.single-packing-list', ['order' => $order]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->stream();
        }, 'packing_list_' . $order->transaction_code . '.pdf');
    }

    /**
     * Export selected multiple orders as one PDF
     */
    public function exportSelected()
    {
        if (empty($this->selectedOrders)) {
            return;
        }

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
