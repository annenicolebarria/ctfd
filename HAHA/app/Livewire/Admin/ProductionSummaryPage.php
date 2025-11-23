<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use App\Models\RawMaterial;
use App\Models\JobOrder;
use App\Models\ProductionSummary;

class ProductionSummaryPage extends Component
{
    public $summaries = [];
    public $search = '';
    public $filterStatus = '';
    public $showViewModal = false;
    public $selectedSummary = null;
    public $deleteId = null;
    public $showDeleteConfirm = false;

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->showDeleteConfirm = true;
    }

    public function openViewModal($id)
    {
        info('✅ openViewModal called with ID: ' . $id);

        $summary = ProductionSummary::find($id);

        if (!$summary) {
            $this->dispatch('alert', [
                'type' => 'error',
                'title' => 'Not Found',
                'message' => 'Could not find this record in production summaries.'
            ]);
            return;
        }

        // 🔍 Auto-detect which table to load from
        $source = strtolower(trim($summary->source_type));

        switch ($source) {
            case 'raw material':
                $data = \App\Models\RawMaterial::find($summary->source_id);
                if ($data) {
                    $summary->name = $data->name;
                    $summary->category = $data->category ?? 'Raw Material';
                    $summary->status = ucfirst(str_replace('_', ' ', $data->status));
                    $summary->quantity = $data->current_stock ?? 0;
                    $summary->notes = 'Loaded from raw_materials table';
                    $summary->created_at = $data->created_at;
                    $summary->updated_at = $data->updated_at;
                }
                break;

            case 'finished goods checker':
            case 'finished goods':
                $data = DB::table('sales_histories')->find($summary->source_id);
                if ($data) {
                    $summary->name = $data->product ?? 'Finished Product';
                    $summary->category = 'Finished Goods';
                    $summary->status = $data->status ?? 'Ready for Packaging';
                    $summary->quantity = $data->stock ?? 0;
                    $summary->updated_at = $data->updated_at ?? now();
                    $summary->notes = 'Loaded from sales_histories table';
                }
                break;

            case 'job order':
            case 'job orders':
                $data = \App\Models\JobOrder::find($summary->source_id);
                if ($data) {
                    $summary->name = $data->product ?? 'Unnamed Job';
                    $summary->category = 'Job Order';
                    $summary->status = ucfirst($data->status ?? 'Completed');
                    $summary->quantity = $data->total_items ?? 1;
                    $summary->revenue = $data->total_price ?? 0;
                    $summary->updated_at = $data->updated_at;
                    $summary->notes = 'Loaded from job_orders table';
                }
                break;

            default:
                $summary->notes = '⚠ Unknown source type: ' . $summary->source_type;
                break;
        }

        // ✅ Store and show modal
        $this->selectedSummary = $summary;
        $this->showViewModal = true;

        // Refresh component to ensure updated data renders
        $this->dispatch('$refresh');
    }


    public function closeViewModal()
    {
        $this->showViewModal = false;
        $this->selectedSummary = null;
    }


    public function mount()
    {
        $this->loadSummaries();
    }

    // 🔍 Apply search or dropdown filters
    public function updated($field)
    {
        if (in_array($field, ['search', 'filterStatus'])) {
            $this->loadSummaries();
        }
    }

    // 🔁 Load and filter results
    public function loadSummaries()
    {
        $query = ProductionSummary::query(); // include all sources

        // ✅ Case-insensitive + space/underscore tolerant filtering
        if (filled($this->filterStatus)) {
            $normalizedStatus = strtolower(trim(str_replace('_', ' ', $this->filterStatus)));
            $query->whereRaw("LOWER(REPLACE(status, '_', ' ')) = ?", [$normalizedStatus]);
        }

        // 🔍 Search logic
        if (filled($this->search)) {
            $searchTerm = '%' . $this->search . '%';
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', $searchTerm)
                    ->orWhere('category', 'like', $searchTerm)
                    ->orWhere('status', 'like', $searchTerm)
                    ->orWhere('source_type', 'like', $searchTerm);
            });
        }

        // ✅ Fetch and clean display
        $this->summaries = $query->latest()->get()->map(function ($summary) {
            // Auto-label if empty
            if (empty($summary->name) || strtolower($summary->name) === 'n/a') {
                $summary->name = ucfirst($summary->source_type ?? 'Unknown');
            }
            return $summary;
        });
    }

    public function applySearch()
    {
        $this->loadSummaries();
    }

    // ✅ SYNC ALL MODULE DATA (no deletion)
    public function syncData()
    {
        DB::transaction(function () {
            // 1️⃣ COPY RAW MATERIALS
            $materials = RawMaterial::whereIn('status', ['low_stock', 'in_stock', 'rejected'])->get();
            foreach ($materials as $m) {
                ProductionSummary::updateOrCreate(
                    [
                        'source_type' => 'Raw Material',
                        'source_id' => $m->id,
                    ],
                    [
                        'name' => $m->name,
                        'category' => 'Raw Material',
                        'status' => ucfirst(str_replace('_', ' ', $m->status)),
                        'quantity' => $m->current_stock ?? 0,
                        'revenue' => 0,
                        'notes' => 'Copied from Raw Materials (no deletion)',
                        'created_at' => $m->created_at,
                        'updated_at' => $m->updated_at,
                    ]
                );
            }

            // 2️⃣ COPY FINISHED GOODS CHECKER DATA (from sales_histories)
            if (
                DB::table('sqlite_master')
                    ->where('type', 'table')
                    ->where('name', 'sales_histories')
                    ->exists()
            ) {
                $histories = DB::table('sales_histories')->get();
                foreach ($histories as $h) {
                    ProductionSummary::updateOrCreate(
                        [
                            'source_type' => 'Finished Goods Checker',
                            'source_id' => $h->id,
                        ],
                        [
                            'name' => $h->product ?? 'Finished Product',
                            'category' => 'Finished Goods',
                            'status' => $h->status ?? 'Ready for Packaging',
                            'quantity' => $h->stock ?? 0,
                            'revenue' => 0,
                            'notes' => 'Copied from Finished Goods Checker (no deletion)',
                            'created_at' => $h->created_at ?? now(),
                            'updated_at' => $h->updated_at ?? now(),
                        ]
                    );
                }
            }

            // 3️⃣ COPY COMPLETED JOB ORDERS
            $completedJobs = JobOrder::where('status', 'completed')->get();
            foreach ($completedJobs as $job) {
                ProductionSummary::updateOrCreate(
                    [
                        'source_type' => 'Job Order',
                        'source_id' => $job->id,
                    ],
                    [
                        'name' => $job->product ?? 'Unnamed Job',
                        'category' => 'Job Order',
                        'status' => ucfirst($job->status),
                        'quantity' => $job->total_items ?? 1,
                        'revenue' => $job->total_price ?? 0,
                        'notes' => 'Copied from Job Orders (no deletion)',
                        'created_at' => $job->created_at,
                        'updated_at' => $job->updated_at,
                    ]
                );
            }
        });

        // ✅ Reload table immediately after sync
        $this->reset('summaries');
        $this->loadSummaries();
        $this->dispatch('alert', [
            'type' => 'success',
            'title' => 'Production Summary Synced',
            'message' => 'All data copied successfully — now includes Finished Goods Checker!',
        ]);
        $this->dispatch('$refresh');
    }
    public function deleteSummary($id)
    {
        $summary = \App\Models\ProductionSummary::find($id);

        if (!$summary) {
            $this->dispatch('alert', [
                'type' => 'error',
                'title' => 'Not Found',
                'message' => 'This record no longer exists.',
            ]);
            return;
        }

        $summary->delete();

        $this->loadSummaries(); // refresh table

        $this->dispatch('alert', [
            'type' => 'success',
            'title' => 'Deleted',
            'message' => 'Record deleted successfully!',
        ]);
    }

    public function render()
    {
        return view('livewire.admin.production-summary')
            ->layout('components.layouts.base');

    }

}
