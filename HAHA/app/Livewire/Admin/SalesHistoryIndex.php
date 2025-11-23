<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\SalesHistory as SalesHistoryModel;
use App\Models\Order;
use App\Models\SalesOrderForm;
use Livewire\WithPagination;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class SalesHistoryIndex extends Component
{
    use WithPagination;

    public $selectedMonth;
    public $selectedYear;
    public $search = '';
    public $viewSof = false;
    public $selectedSof;
    public $startDate;
    public $endDate;

    public function mount()
    {
        $this->selectedMonth = Carbon::now()->month;
        $this->selectedYear = Carbon::now()->year;
    }

    public function render()
    {
        $salesHistories = SalesHistoryModel::with(['user', 'order', 'salesOrderForms.product'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('sof_number', 'like', '%' . $this->search . '%')
                        ->orWhereHas('user', function ($q) {
                            $q->where('name', 'like', '%' . $this->search . '%');
                        });
                });
            })
            ->whereMonth('created_at', $this->selectedMonth)
            ->whereYear('created_at', $this->selectedYear)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $months = collect(range(1, 12))->map(function ($month) {
            return [
                'value' => $month,
                'label' => Carbon::create()->month($month)->format('F')
            ];
        });

        $years = collect(range(Carbon::now()->year - 2, Carbon::now()->year))->map(function ($year) {
            return [
                'value' => $year,
                'label' => $year
            ];
        });

        return view('livewire.admin.sales-history', [
            'salesHistories' => $salesHistories,
            'months' => $months,
            'years' => $years
        ]);
    }

    public function viewSof($sofId)
    {
        $this->selectedSof = SalesHistoryModel::with(['user', 'order', 'salesOrderForms.product'])
            ->findOrFail($sofId);
        $this->viewSof = true;
    }

    public function closeSof()
    {
        $this->viewSof = false;
        $this->selectedSof = null;
    }

    public function downloadSof($sofId)
    {
        $salesHistory = SalesHistoryModel::with(['user', 'order', 'salesOrderForms.product'])
            ->findOrFail($sofId);

        $pdf = PDF::loadView('pdf.sales-order-form', ['salesHistory' => $salesHistory]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'SOF-' . $salesHistory->sof_number . '.pdf');
    }

    public function generateMonthlyReport()
    {
        $salesHistories = SalesHistoryModel::with(['user', 'order', 'salesOrderForms.product'])
            ->whereMonth('created_at', $this->selectedMonth)
            ->whereYear('created_at', $this->selectedYear)
            ->get();

        $totalSales = $salesHistories->sum('total_amount');
        $totalOrders = $salesHistories->count();
        $totalProducts = $salesHistories->sum(function ($history) {
            return $history->salesOrderForms->sum('quantity');
        });

        // ✅ Add this block to trigger Sales Activity notification
        try {
            $notify = app(\App\Services\NotificationService::class);
            $notify->notifyProductSalesActivity('report_generated', [
                'month' => Carbon::create()->month($this->selectedMonth)->format('F'),
                'year' => $this->selectedYear,
                'total_sales' => $totalSales,
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to send sales activity notification: ' . $e->getMessage());
        }

        return [
            'totalSales' => $totalSales,
            'totalOrders' => $totalOrders,
            'totalProducts' => $totalProducts
        ];

    }


    public function downloadSalesByDateRange()
    {
        if (!$this->startDate || !$this->endDate) {
            session()->flash('error', 'Please select both start and end dates.');
            return;
        }

        $salesHistories = SalesHistoryModel::with(['user', 'order', 'salesOrderForms.product'])
            ->whereBetween('created_at', [$this->startDate, $this->endDate])
            ->orderBy('created_at', 'desc')
            ->get();

        if ($salesHistories->isEmpty()) {
            session()->flash('error', 'No sales found for the selected date range.');
            return;
        }

        // ✅ NEW: Send Sales Activity Notification
        try {
            $notify = app(\App\Services\NotificationService::class);
            $notify->notifyProductSalesActivity('export_completed', [
                'start_date' => $this->startDate,
                'end_date' => $this->endDate,
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to send sales export notification: ' . $e->getMessage());
        }

        // Continue with PDF export
        $pdf = Pdf::loadView('pdf.sales-order-form-range', ['salesHistories' => $salesHistories]);
        $filename = 'sales-history-' . $this->startDate . '_to_' . $this->endDate . '.pdf';

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, $filename);
    }
}