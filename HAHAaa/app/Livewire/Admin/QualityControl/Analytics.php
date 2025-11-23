<?php

namespace App\Livewire\Admin\QualityControl;

use App\Models\Order;
use App\Models\QualityControlIssue;
use App\Models\Product;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Carbon\Carbon;

class Analytics extends Component
{
    use WithPagination;

    #[Title('Quality Control Analytics')]

    public $dateFrom;
    public $dateTo;
    public $selectedCategory = 'all';
    public $selectedSeverity = 'all';
    public $selectedStatus = 'all';
    public $search = '';
    public $perPage = 10;

    public function mount()
    {
        $this->dateFrom = now()->subDays(30)->format('Y-m-d');
        $this->dateTo = now()->format('Y-m-d');
    }

    public function getOverviewStats()
    {
        $query = QualityControlIssue::query()
            ->whereBetween('created_at', [Carbon::parse($this->dateFrom)->startOfDay(), Carbon::parse($this->dateTo)->endOfDay()]);

        $totalIssues = $query->count();
        $openIssues = $query->clone()->open()->count();
        $resolvedIssues = $query->clone()->resolved()->count();
        $criticalIssues = $query->clone()->bySeverity('critical')->count();

        // Defect rate calculation
        $totalOrders = Order::whereBetween('created_at', [Carbon::parse($this->dateFrom)->startOfDay(), Carbon::parse($this->dateTo)->endOfDay()])
            ->whereNotIn('order_status', ['Cancelled'])
            ->count();

        $defectRate = $totalOrders > 0 ? ($totalIssues / $totalOrders) * 100 : 0;

        // Cancellation rate
        $cancelledOrders = Order::whereBetween('created_at', [Carbon::parse($this->dateFrom)->startOfDay(), Carbon::parse($this->dateTo)->endOfDay()])
            ->where('order_status', 'Cancelled')
            ->count();

        $cancellationRate = $totalOrders > 0 ? ($cancelledOrders / $totalOrders) * 100 : 0;

        return [
            'total_issues' => $totalIssues,
            'open_issues' => $openIssues,
            'resolved_issues' => $resolvedIssues,
            'critical_issues' => $criticalIssues,
            'defect_rate' => round($defectRate, 2),
            'cancellation_rate' => round($cancellationRate, 2),
            'total_orders' => $totalOrders,
            'cancelled_orders' => $cancelledOrders
        ];
    }

    public function getIssuesByCategory()
    {
        return QualityControlIssue::query()
            ->whereBetween('created_at', [Carbon::parse($this->dateFrom)->startOfDay(), Carbon::parse($this->dateTo)->endOfDay()])
            ->selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->orderBy('count', 'desc')
            ->get()
            ->mapWithKeys(function ($item) {
                return [ucfirst(str_replace('_', ' ', $item->category)) => $item->count];
            });
    }

    public function getIssuesByType()
    {
        return QualityControlIssue::query()
            ->whereBetween('created_at', [Carbon::parse($this->dateFrom)->startOfDay(), Carbon::parse($this->dateTo)->endOfDay()])
            ->selectRaw('issue_type, COUNT(*) as count')
            ->groupBy('issue_type')
            ->orderBy('count', 'desc')
            ->get()
            ->mapWithKeys(function ($item) {
                return [ucfirst($item->issue_type) => $item->count];
            });
    }

    public function getIssuesBySeverity()
    {
        return QualityControlIssue::query()
            ->whereBetween('created_at', [Carbon::parse($this->dateFrom)->startOfDay(), Carbon::parse($this->dateTo)->endOfDay()])
            ->selectRaw('severity, COUNT(*) as count')
            ->groupBy('severity')
            ->orderBy('count', 'desc')
            ->get()
            ->mapWithKeys(function ($item) {
                return [ucfirst($item->severity) => $item->count];
            });
    }

    public function getIssuesByStatus()
    {
        return QualityControlIssue::query()
            ->whereBetween('created_at', [Carbon::parse($this->dateFrom)->startOfDay(), Carbon::parse($this->dateTo)->endOfDay()])
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->orderBy('count', 'desc')
            ->get()
            ->mapWithKeys(function ($item) {
                return [ucfirst($item->status) => $item->count];
            });
    }

    public function getTrendData()
    {
        $days = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $issues = QualityControlIssue::whereDate('created_at', $date)->count();
            $cancellations = Order::whereDate('created_at', $date)
                ->where('order_status', 'Cancelled')
                ->count();

            $days[] = [
                'date' => $date,
                'issues' => $issues,
                'cancellations' => $cancellations
            ];
        }
        return $days;
    }

    public function getTopProblematicProducts()
    {
        return Order::query()
            ->with('product')
            ->whereBetween('created_at', [Carbon::parse($this->dateFrom)->startOfDay(), Carbon::parse($this->dateTo)->endOfDay()])
            ->where('order_status', 'Cancelled')
            ->selectRaw('product_id, COUNT(*) as cancellation_count')
            ->groupBy('product_id')
            ->orderBy('cancellation_count', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($order) {
                return [
                    'product_name' => $order->product->product_name ?? 'Unknown Product',
                    'cancellation_count' => $order->cancellation_count,
                    'product_id' => $order->product_id
                ];
            });
    }

    public function getIssuesList()
    {
        $query = QualityControlIssue::with(['order.product', 'user'])
            ->whereBetween('created_at', [Carbon::parse($this->dateFrom)->startOfDay(), Carbon::parse($this->dateTo)->endOfDay()]);

        if ($this->selectedCategory !== 'all') {
            $query->byCategory($this->selectedCategory);
        }

        if ($this->selectedSeverity !== 'all') {
            $query->bySeverity($this->selectedSeverity);
        }

        if ($this->selectedStatus !== 'all') {
            $query->byStatus($this->selectedStatus);
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('description', 'like', '%' . $this->search . '%')
                    ->orWhere('reason', 'like', '%' . $this->search . '%')
                    ->orWhereHas('order.product', function ($productQuery) {
                        $productQuery->where('product_name', 'like', '%' . $this->search . '%');
                    })
                    ->orWhereHas('user', function ($userQuery) {
                        $userQuery->where('name', 'like', '%' . $this->search . '%');
                    });
            });
        }

        return $query->orderBy('created_at', 'desc')->paginate($this->perPage);
    }

    public function updateIssueStatus($issueId, $status)
    {
        $issue = QualityControlIssue::findOrFail($issueId);
        $issue->update([
            'status' => $status,
            'resolved_by' => auth()->id(),
            'resolved_at' => $status === 'resolved' ? now() : null
        ]);

        $this->dispatch('toastr', data: [
            'type' => 'success',
            'message' => 'Issue status updated successfully'
        ]);
    }

    public function addResolutionNotes($issueId, $notes)
    {
        $issue = QualityControlIssue::findOrFail($issueId);
        $issue->update([
            'resolution_notes' => $notes,
            'resolved_by' => auth()->id(),
            'resolved_at' => now()
        ]);

        $this->dispatch('toastr', data: [
            'type' => 'success',
            'message' => 'Resolution notes added successfully'
        ]);
    }

    public function refresh()
    {
        $this->dispatch('toastr', data: [
            'type' => 'success',
            'message' => 'Analytics data refreshed successfully!'
        ]);
    }

    public function render()
    {
        $overviewStats = $this->getOverviewStats();
        $issuesByCategory = $this->getIssuesByCategory();
        $issuesByType = $this->getIssuesByType();
        $issuesBySeverity = $this->getIssuesBySeverity();
        $issuesByStatus = $this->getIssuesByStatus();
        $trendData = $this->getTrendData();
        $topProblematicProducts = $this->getTopProblematicProducts();
        $issuesList = $this->getIssuesList();

        return view('livewire.admin.quality-control.analytics', [
            'overviewStats' => $overviewStats,
            'issuesByCategory' => $issuesByCategory,
            'issuesByType' => $issuesByType,
            'issuesBySeverity' => $issuesBySeverity,
            'issuesByStatus' => $issuesByStatus,
            'trendData' => $trendData,
            'topProblematicProducts' => $topProblematicProducts,
            'issuesList' => $issuesList
        ]);
    }
}
