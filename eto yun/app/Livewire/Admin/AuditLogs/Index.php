<?php

namespace App\Livewire\Admin\AuditLogs;

use App\Models\AuditLog;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;

class Index extends Component
{
    use WithPagination;

    #[Title('System Audit Logs')]

    public $search = '';
    public $actionFilter = '';
    public $resourceFilter = '';
    public $riskLevelFilter = '';
    public $userFilter = '';
    public $dateFrom = '';
    public $dateTo = '';
    public $perPage = 25;
    public $sortBy = 'created_at';
    public $sortDirection = 'desc';

    public function mount()
    {
        $this->dateFrom = now()->subDays(30)->format('Y-m-d');
        $this->dateTo = now()->format('Y-m-d');
    }

    public function updated($propertyName)
    {
        // Reset pagination when any filter changes
        $this->resetPage();
    }

    public function render()
    {
        $auditLogs = $this->getAuditLogs();
        $stats = $this->getStats();
        $users = User::select('id', 'name')->get();
        
        return view('livewire.admin.audit-logs.index', compact('auditLogs', 'stats', 'users'));
    }

    private function getAuditLogs()
    {
        $query = AuditLog::with('user');
        
        
        if (!empty($this->search)) {
            $searchTerm = trim($this->search);
            $query->where(function ($q) use ($searchTerm) {
                $q->where('description', 'like', '%' . $searchTerm . '%')
                  ->orWhere('action', 'like', '%' . $searchTerm . '%')
                  ->orWhere('resource_type', 'like', '%' . $searchTerm . '%')
                  ->orWhere('ip_address', 'like', '%' . $searchTerm . '%')
                  ->orWhereHas('user', function ($userQuery) use ($searchTerm) {
                      $userQuery->where('name', 'like', '%' . $searchTerm . '%')
                               ->orWhere('email', 'like', '%' . $searchTerm . '%');
                  });
            });
        }
        
        if ($this->actionFilter) {
            $query->where('action', $this->actionFilter);
        }
        
        if ($this->resourceFilter) {
            $query->where('resource_type', $this->resourceFilter);
        }
        
        if ($this->riskLevelFilter) {
            $query->where('risk_level', $this->riskLevelFilter);
        }
        
        if ($this->userFilter) {
            $query->where('user_id', $this->userFilter);
        }
        
        if ($this->dateFrom) {
            $query->whereDate('created_at', '>=', $this->dateFrom);
        }
        
        if ($this->dateTo) {
            $query->whereDate('created_at', '<=', $this->dateTo);
        }
        
        return $query->orderBy($this->sortBy, $this->sortDirection)->paginate($this->perPage);
    }

    private function getStats()
    {
        $baseQuery = AuditLog::query();
        
        if ($this->dateFrom) $baseQuery->whereDate('created_at', '>=', $this->dateFrom);
        if ($this->dateTo) $baseQuery->whereDate('created_at', '<=', $this->dateTo);

        return [
            'total_actions' => $baseQuery->count(),
            'high_risk_actions' => (clone $baseQuery)->whereIn('risk_level', ['HIGH', 'CRITICAL'])->count(),
            'unique_users' => (clone $baseQuery)->distinct('user_id')->count('user_id'),
            'failed_actions' => (clone $baseQuery)->where('status_code', '>=', 400)->count(),
            'login_events' => (clone $baseQuery)->where('action', 'LOGIN')->count(),
            'logout_events' => (clone $baseQuery)->where('action', 'LOGOUT')->count(),
        ];
    }

    public function clearFilters()
    {
        $this->search = '';
        $this->actionFilter = '';
        $this->resourceFilter = '';
        $this->riskLevelFilter = '';
        $this->userFilter = '';
        $this->dateFrom = now()->subDays(30)->format('Y-m-d');
        $this->dateTo = now()->format('Y-m-d');
        $this->resetPage();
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

}