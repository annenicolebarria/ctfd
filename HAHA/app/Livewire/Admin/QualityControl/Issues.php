<?php

namespace App\Livewire\Admin\QualityControl;

use App\Models\QualityControlIssue;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

class Issues extends Component
{
    use WithPagination;

    #[Title('Quality Control Issues')]

    public $search = '';
    public $selectedCategory = 'all';
    public $selectedSeverity = 'all';
    public $selectedStatus = 'all';
    public $perPage = 10;

    public function resetFilters()
    {
        $this->search = '';
        $this->selectedCategory = 'all';
        $this->selectedSeverity = 'all';
        $this->selectedStatus = 'all';
        $this->resetPage();
    }

    public function updateStatus($issueId, $status)
    {
        try {
            $issue = QualityControlIssue::findOrFail($issueId);
            
            $issue->update([
                'status' => $status,
                'resolved_by' => auth()->id(),
                'resolved_at' => now(),
            ]);

            $this->dispatch('alert', [
                'title' => 'Status Updated',
                'type' => 'success',
                'message' => "Issue #{$issueId} status updated to " . ucfirst($status)
            ]);

        } catch (\Exception $e) {
            $this->dispatch('alert', [
                'title' => 'Error',
                'type' => 'error',
                'message' => 'Failed to update issue status. Please try again.'
            ]);
        }
    }

    public function render()
    {
        $query = QualityControlIssue::with(['order.product', 'user'])
            ->when($this->search, function ($q) {
                $q->where(function ($query) {
                    $query->where('description', 'like', '%' . $this->search . '%')
                          ->orWhere('reason', 'like', '%' . $this->search . '%')
                          ->orWhereHas('order.product', function ($productQuery) {
                              $productQuery->where('product_name', 'like', '%' . $this->search . '%');
                          })
                          ->orWhereHas('user', function ($userQuery) {
                              $userQuery->where('name', 'like', '%' . $this->search . '%');
                          });
                });
            })
            ->when($this->selectedCategory !== 'all', function ($q) {
                $q->byCategory($this->selectedCategory);
            })
            ->when($this->selectedSeverity !== 'all', function ($q) {
                $q->bySeverity($this->selectedSeverity);
            })
            ->when($this->selectedStatus !== 'all', function ($q) {
                $q->byStatus($this->selectedStatus);
            });

        $issues = $query->orderBy('created_at', 'desc')->paginate($this->perPage);

        return view('livewire.admin.quality-control.issues', [
            'issues' => $issues
        ]);
    }
}
