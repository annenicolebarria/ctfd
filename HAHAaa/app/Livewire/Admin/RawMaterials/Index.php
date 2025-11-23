<?php

namespace App\Livewire\Admin\RawMaterials;

use App\Models\RawMaterial;
use App\Models\MaterialCheck;
use App\Models\MaterialReport;
use Livewire\Component;
use Livewire\WithPagination;
use Carbon\Carbon;
use Livewire\Attributes\On;
use Illuminate\Database\QueryException;

class Index extends Component
{
    use WithPagination;

    public $showCreateModal = false;
    public $showCheckModal = false;
    public $showReportModal = false;
    public $selectedMaterial = null;
    public $showAddStockModal = false;
    public $add_stock_amount;
    public $add_stock_notes;

    // Form fields
    public $name;
    public $code;
    public $category;
    public $current_stock;
    public $minimum_stock;
    public $unit;
    public $supplier;

    // Check fields
    public $check_stock;
    public $check_notes;
    public $check_status;

    protected $rules = [
        'name' => 'required|string|max:255',
        'code' => 'required|string|unique:raw_materials,code',
        'category' => 'required|string',
        'current_stock' => 'required|numeric|min:0',
        'minimum_stock' => 'required|numeric|min:1',
        'unit' => 'required|string',
        'supplier' => 'nullable|string',
    ];

    protected $messages = [
        'minimum_stock.min' => 'Minimum stock must be at least 1 to avoid division by zero errors.',
    ];

    public function mount($id = null)
    {
        if ($id) {
            $this->selectedMaterial = \App\Models\RawMaterial::find($id);
        }
    }

    public function updatedCategory()
    {
        if ($this->category) {
            $this->code = $this->generateMaterialCode($this->category);
        } else {
            $this->code = '';
        }
    }

    private function generateMaterialCode($category)
    {
        // Category prefixes
        $prefixes = [
            'Ceramic Material' => 'CER',
            'Metal Alloys' => 'MET',
            'Composite Resins' => 'RES',
            'Acrylic Resins' => 'ACR',
            'Glass Ionomer Cements' => 'GLA',
            'Zirconia' => 'ZIR',
            'Amalgam' => 'AMA',
            'Provisional/Temporary Materials' => 'PRO',
            'Finishing & Polishing' => 'FIN',
        ];

        $prefix = $prefixes[$category] ?? 'MAT';

        // Generate unique code
        $attempts = 0;
        do {
            // Get the next number for this category
            $lastMaterial = RawMaterial::where('code', 'like', $prefix . '%')
                ->orderBy('code', 'desc')
                ->first();

            if ($lastMaterial && strlen($lastMaterial->code) >= 3) {
                $lastCode = $lastMaterial->code;
                $lastNumber = (int) substr($lastCode, -3);
                $newNumber = $lastNumber + 1 + $attempts;
            } else {
                $newNumber = 1 + $attempts;
            }

            // Ensure newNumber is positive
            $newNumber = max(1, $newNumber);

            $code = $prefix . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
            $attempts++;
        } while (RawMaterial::where('code', $code)->exists() && $attempts < 100);

        return $code;
    }

    public function createMaterial()
    {
        \Log::info('Creating material with data:', [
            'name' => $this->name,
            'code' => $this->code,
            'category' => $this->category,
            'current_stock' => $this->current_stock,
            'minimum_stock' => $this->minimum_stock,
            'unit' => $this->unit,
            'supplier' => $this->supplier
        ]);

        // Ensure code is generated before validation
        if (!$this->code && $this->category) {
            $this->code = $this->generateMaterialCode($this->category);
            \Log::info('Generated code:', ['code' => $this->code]);
        }

        $this->dispatch('alert', [
            'type' => 'error',
            'title' => 'Missing Category',
            'message' => 'Please select a category so the material code can be generated.'
        ]);
        $this->dispatch('closeModal');

        try {
            $this->validate();
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::info('Validation failed:', ['errors' => $e->errors()]);

            // If validation fails, check if it's a code uniqueness issue
            if (
                isset($e->errors()['code']) &&
                is_array($e->errors()['code']) &&
                count($e->errors()['code']) > 0 &&
                str_contains($e->errors()['code'][0], 'unique')
            ) {
                \Log::info('Code uniqueness conflict detected, generating new code');
                // Generate a new code if there's a uniqueness conflict
                $this->code = $this->generateMaterialCode($this->category);
                $this->validate();
            } else {
                \Log::info('Other validation errors, throwing exception');
                throw $e;
            }
        }

        $status = $this->current_stock <= $this->minimum_stock ?
            ($this->current_stock == 0 ? 'out_of_stock' : 'low_stock') :
            'in_stock';

        $material = RawMaterial::create([
            'name' => $this->name,
            'code' => $this->code,
            'category' => $this->category,
            'current_stock' => $this->current_stock,
            'minimum_stock' => $this->minimum_stock,
            'unit' => $this->unit,
            'supplier' => $this->supplier,
            'last_checked_at' => now(),
            'status' => $status
        ]);

        if ($status !== 'in_stock') {
            $this->generateReport($material);
        }

        $this->reset(['showCreateModal', 'name', 'code', 'category', 'current_stock', 'minimum_stock', 'unit', 'supplier']);
        $this->dispatch('alert', [
            'type' => 'success',
            'title' => 'Material Added!',
            'message' => 'The new raw material has been successfully added.'
        ]);

    }

    public function checkMaterial($id)
    {
        $this->selectedMaterial = RawMaterial::find($id);
        $this->check_stock = $this->selectedMaterial->current_stock;
        $this->showCheckModal = true;
        $this->dispatch('showCheckModal');
    }

    public function saveMaterialCheck()
    {
        try {
            $this->validate([
                'check_stock' => 'required|numeric|min:0',
                'check_notes' => 'nullable|string',
            ]);

            $previousStock = $this->selectedMaterial->current_stock;
            $newStock = $this->check_stock;

            // Create material check record
            MaterialCheck::create([
                'raw_material_id' => $this->selectedMaterial->id,
                'checked_by' => auth()->user()->name ?? 'System',

                'previous_stock' => $previousStock,
                'current_stock' => $newStock,
                'status' => $this->determineStatus($newStock, $this->selectedMaterial->minimum_stock),
                'notes' => $this->check_notes,
                'check_date' => now()
            ]);

            // Update material stock
            $status = $newStock <= $this->selectedMaterial->minimum_stock ?
                ($newStock == 0 ? 'out_of_stock' : 'low_stock') :
                'in_stock';

            $this->selectedMaterial->update([
                'current_stock' => $newStock,
                'last_checked_at' => now(),
                'status' => $status
            ]);

            if ($status !== 'in_stock') {
                $this->generateReport($this->selectedMaterial);
            }

            $this->reset(['showCheckModal', 'check_stock', 'check_notes', 'selectedMaterial']);
            $this->dispatch('closeModal');
            $this->dispatch('showSuccessModal', [
                'title' => 'Material Checked!',
                'message' => 'Material stock check has been recorded successfully.'
            ]);

        } catch (QueryException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'title' => 'Database Warning',
                'message' => 'Failed to record material check. Please refresh or verify the database tables.'
            ]);
        }
    }

    private function determineStatus($currentStock, $minimumStock)
    {
        if ($currentStock == 0) {
            return 'out_of_stock';
        } elseif ($currentStock <= $minimumStock) {
            return 'low_stock';
        }
        return 'in_stock';
    }



    private function generateReport($material)
    {
        try {
            $maxRetries = 3;
            $retryCount = 0;

            while ($retryCount < $maxRetries) {
                try {
                    MaterialReport::create([
                        'report_number' => MaterialReport::generateReportNumber(),
                        'raw_material_id' => $material->id,
                        'current_stock' => $material->current_stock,
                        'minimum_required' => $material->minimum_stock,
                        'shortage_amount' => max(0, $material->minimum_stock - $material->current_stock),
                        'priority' => $this->determinePriority($material),
                        'generated_by' => auth()->id()
                    ]);
                    return;
                } catch (\Illuminate\Database\QueryException $e) {
                    if ($e->getCode() == 23000 && strpos($e->getMessage(), 'UNIQUE constraint failed') !== false) {
                        $retryCount++;
                        if ($retryCount >= $maxRetries)
                            throw $e;
                        usleep(100000);
                    } else {
                        throw $e;
                    }
                }
            }

        } catch (QueryException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'title' => 'Database Warning',
                'message' => 'Unable to generate report (table may be missing or locked).',
            ]);
        }
    }


    private function determinePriority($material)
    {
        $shortage = $material->minimum_stock - $material->current_stock;

        // Avoid division by zero
        if ($material->minimum_stock == 0) {
            return $material->current_stock == 0 ? 'urgent' : 'low';
        }

        $shortagePercentage = ($shortage / $material->minimum_stock) * 100;

        if ($material->current_stock == 0) {
            return 'urgent';
        } elseif ($shortagePercentage >= 75) {
            return 'high';
        } elseif ($shortagePercentage >= 50) {
            return 'medium';
        }
        return 'low';
    }

    public function openAddStockModal($id)
    {
        $this->selectedMaterial = RawMaterial::find($id);
        $this->add_stock_amount = null;
        $this->add_stock_notes = null;
        $this->showAddStockModal = true;
        $this->dispatch('showAddStockModal');
    }
    public function addStock()
    {
        try {
            $this->validate([
                'add_stock_amount' => 'required|numeric|min:1',
                'add_stock_notes' => 'nullable|string',
            ]);

            $material = $this->selectedMaterial;
            $previousStock = $material->current_stock;
            $newStock = $material->current_stock + $this->add_stock_amount;

            MaterialCheck::create([
                'raw_material_id' => $material->id,
                'checked_by' => auth()->user()->name ?? 'System',
                'previous_stock' => $previousStock,
                'current_stock' => $newStock,
                'status' => $this->determineStatus($newStock, $material->minimum_stock),
                'notes' => $this->add_stock_notes,
                'check_date' => now()
            ]);

            $status = $newStock <= $material->minimum_stock ?
                ($newStock == 0 ? 'out_of_stock' : 'low_stock') :
                'in_stock';

            $material->update([
                'current_stock' => $newStock,
                'last_checked_at' => now(),
                'status' => $status
            ]);

            if ($status !== 'in_stock') {
                $this->generateReport($material);
            }

            $this->reset(['showAddStockModal', 'add_stock_amount', 'add_stock_notes', 'selectedMaterial']);
            $this->dispatch('closeModal');
            $this->dispatch('showSuccessModal', [
                'title' => 'Stock Added!',
                'message' => 'Stock has been successfully updated for this material.'
            ]);

        } catch (\Throwable $e) {
            dd($e->getMessage()); // 👈 show exact error
        }
    }
    public function markAsDone($id)
    {
        $material = RawMaterial::find($id);

        if ($material) {
            $material->update(['is_done' => true]);

            // ✅ Optional: hide the card instantly
            $this->dispatch('hide-card', ['id' => $id]);

            // ✅ Optional toast message (non-blocking)
            $this->dispatch('alert', [
                'type' => 'success',
                'title' => 'Deleted!',
                'message' => 'Material has been marked as deleted successfully.'
            ]);
        }
    }


    // Step 1: Trigger SweetAlert confirmation// Step 1: Ask for confirmation via SweetAlert
    public function promptDelete($id)
    {
        $material = RawMaterial::find($id);

        if (!$material) {
            $this->dispatch('alert', [
                'type' => 'error',
                'title' => 'Error!',
                'message' => 'Material not found.'
            ]);
            return;
        }

        // Tell the browser to show confirmation popup
        $this->dispatch('confirmDeletePrompt', [
            'id' => $material->id,
            'name' => $material->name,
        ]);
    }

    #[On('confirmDelete')]
    public function deleteMaterial($id)
    {
        $material = RawMaterial::find($id);

        if (!$material) {
            $this->dispatch('alert', [
                'type' => 'error',
                'title' => 'Error!',
                'message' => 'Material not found.',
            ]);
            return;
        }

        $material->delete();

        $this->dispatch('alert', [
            'type' => 'success',
            'title' => 'Deleted!',
            'message' => 'Material deleted successfully.',
        ]);
    }













    public function resetForm()
    {
        $this->reset([
            'name',
            'code',
            'category',
            'current_stock',
            'minimum_stock',
            'unit',
            'supplier',
            'showCreateModal'
        ]);
        $this->resetErrorBag();
    }

    public function hideSuggestions()
    {
        // This method can be used to hide any suggestion dropdowns
        // Currently handled by frontend JavaScript
    }
    public function rejectMaterial($id)
    {
        $material = \App\Models\RawMaterial::find($id);

        if (!$material) {
            $this->dispatch('alert', [
                'type' => 'error',
                'title' => 'Error!',
                'message' => 'Material not found!'
            ]);
            return;
        }

        $material->update([
            'status' => 'rejected',
            'remarks' => 'Material rejected on ' . now()->format('M d, Y h:i A'),
        ]);

        $this->dispatch('alert', [
            'type' => 'error',
            'title' => 'Rejected',
            'message' => "{$material->name} has been marked as REJECTED."
        ]);
    }

    public function render()
    {
        $materials = RawMaterial::where('is_done', false)
            ->latest()
            ->withCount(['materialChecks', 'materialReports'])
            ->paginate(10);


        $lowStockCount = RawMaterial::whereIn('status', ['low_stock', 'out_of_stock'])->count();
        $pendingReportsCount = MaterialReport::where('status', 'pending')->count();

        return view('livewire.admin.raw-materials.index', [
            'materials' => $materials,
            'lowStockCount' => $lowStockCount,
            'pendingReportsCount' => $pendingReportsCount
        ]);
    }
}
