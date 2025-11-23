<?php

namespace App\Livewire\Admin\Orders;

use App\Models\Order;
use App\Services\NotificationService;
use Livewire\Component;
use Livewire\WithPagination;
use Dompdf\Dompdf;
use Livewire\Attributes\Title;

class ProductSales extends Component
{
    public $perPage = 5;
    public $search;
    public $sortBy = 'orders.created_at';
    public $sortDirection = 'desc';

    public $pdf;
    public $html;
    public $date_filter = 'All';
    public $startDate;
    public $endDate;

    use WithPagination;

    #[Title('Product Sales')]

    public function downloadPdf()
    {
        $orders = Order::orderBy('created_at', 'desc')
            ->whereIn('order_status', ['Paid', 'Complete', 'Completed', 'Delivered'])
            ->get();


        $grandTotal = $orders->sum('order_total_amount');

        $pdf = new Dompdf();
        $pdf->loadHtml(view('livewire.admin.orders.download-pdf', compact('orders', 'grandTotal'))->render());
        $pdf->set_option('isHtml5ParserEnabled', true);
        $pdf->set_option('defaultFont', 'Helvetica');
        $pdf->set_option('isRemoteEnabled', true);
        $pdf->set_option('chroot', '/');
        $pdf->setPaper('A4', 'portrait');
        $pdf->render();

        // Send notification for sales report generation
        $notificationService = app(NotificationService::class);
        $notificationService->notifyProductSalesActivity('report_generated', [
            'total_orders' => $orders->count(),
            'grand_total' => $grandTotal,
            'generated_by' => auth()->user()->name,
            'generated_at' => now()->toISOString()
        ], "Sales report generated with {$orders->count()} orders totaling ₱" . number_format($grandTotal, 2));

        $filename = 'product-sales-copy.pdf';
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, $filename);
    }

    public function downloadSalesByDateRange()
    {
        if (!$this->startDate || !$this->endDate) {
            session()->flash('error', 'Please select both start and end dates.');
            return;
        }

        // Convert dates to Carbon instances and set end date to end of day
        $startDate = \Carbon\Carbon::parse($this->startDate)->startOfDay();
        $endDate = \Carbon\Carbon::parse($this->endDate)->endOfDay();

        if ($startDate->gt($endDate)) {
            session()->flash('error', 'Start date cannot be after end date.');
            return;
        }

        $orders = Order::with(['product', 'user'])
            ->whereIn('order_status', ['Paid', 'Complete', 'Completed', 'Delivered'])

            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at', 'desc')
            ->get();

        if ($orders->isEmpty()) {
            session()->flash('error', 'No sales found for the selected date range.');
            return;
        }

        $grandTotal = $orders->sum('order_total_amount');

        $pdf = new Dompdf();
        $pdf->loadHtml(view('livewire.admin.orders.download-pdf', compact('orders', 'grandTotal'))->render());
        $pdf->set_option('isHtml5ParserEnabled', true);
        $pdf->set_option('defaultFont', 'Helvetica');
        $pdf->set_option('isRemoteEnabled', true);
        $pdf->set_option('chroot', '/');
        $pdf->setPaper('A4', 'portrait');
        $pdf->render();

        // Send notification for sales report generation with date range
        $notificationService = app(NotificationService::class);
        $notificationService->notifyProductSalesActivity('report_generated', [
            'total_orders' => $orders->count(),
            'grand_total' => $grandTotal,
            'date_range' => $startDate->format('Y-m-d') . ' to ' . $endDate->format('Y-m-d'),
            'generated_by' => auth()->user()->name,
            'generated_at' => now()->toISOString()
        ], "Sales report generated for {$startDate->format('M d, Y')} to {$endDate->format('M d, Y')} with {$orders->count()} orders totaling ₱" . number_format($grandTotal, 2));

        $filename = 'product-sales-' . $startDate->format('Y-m-d') . '_to_' . $endDate->format('Y-m-d') . '.pdf';
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, $filename);
    }

    public function handleSortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function displaySales()
    {
        $query = Order::with(['product', 'user'])->join('users', 'orders.user_id', '=', 'users.id')
            ->select('orders.*', 'users.name', 'products.product_name')
            ->leftJoin('products', 'orders.product_id', '=', 'products.id')
            ->whereIn('order_status', ['Paid', 'Complete', 'Completed', 'Delivered'])

            ->where(function ($query) {
                $query->where('transaction_code', 'like', '%' . $this->search . '%')
                    ->orWhere('order_payment_method', 'like', '%' . $this->search . '%')
                    ->orWhere('users.name', 'like', '%' . $this->search . '%')
                    ->orWhere('products.product_name', 'like', '%' . $this->search . '%')
                    ->orWhere('orders.created_at', 'like', '%' . $this->search . '%');
            });

        // $date = $this->date_filter = 'All';
        switch ($this->date_filter) {
            case 'Today':
                $query->whereDate('orders.created_at', today());
                break;
            case 'Yesterday':
                $query->whereDate('orders.created_at', now()->subDay());
                break;
            case 'This week':
                $query->whereBetween('orders.created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                break;
            case 'Last week':
                $query->whereBetween('orders.created_at', [now()->startOfWeek()->subWeek(), now()->endOfWeek()->subWeek()]);
                break;
            case 'This month':
                $query->whereMonth('orders.created_at', now()->month);
                break;
            case 'Last month':
                $query->whereMonth('orders.created_at', now()->subMonth()->month);
                break;
            case 'This year':
                $query->whereYear('orders.created_at', now()->year);
                break;
            case 'Last year':
                $query->whereYear('orders.created_at', now()->subYear()->year);
                break;
        }

        $orders = $query->orderBy($this->sortBy, $this->sortDirection)
            ->paginate($this->perPage);


        $grandTotal = (clone $query)
            ->whereIn('order_status', ['Paid', 'Complete', 'Completed', 'Delivered'])
            ->sum('order_total_amount');


        return compact('orders', 'grandTotal');
    }

    public function render()
    {
        return view('livewire.admin.orders.product-sales', $this->displaySales());
    }
}
