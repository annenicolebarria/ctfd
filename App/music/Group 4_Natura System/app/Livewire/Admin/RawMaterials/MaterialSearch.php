<?php

namespace App\Livewire\Admin\RawMaterials;

use Livewire\Component;
use App\Models\RawMaterial;

class MaterialSearch extends Component
{
    public string $query = '';
    public array $results = [];
    public ?int $selectedId = null;
    public string $fieldName = 'name';
    public string $placeholder = 'Search material...';

    public function updatedQuery()
    {
        $q = trim($this->query);
        if ($q === '') {
            $this->results = [];
            return;
        }

        $this->results = RawMaterial::query()
            ->where($this->fieldName, 'LIKE', "%{$q}%")
            ->orderBy($this->fieldName)
            ->limit(10)
            ->get(['id', $this->fieldName])
            ->toArray();
    }

    public function pick($id)
    {
        $material = RawMaterial::find($id);
        if (!$material) return;
        
        $this->selectedId = $material->id;
        $this->query = $material->{$this->fieldName};
        $this->results = [];
        
        // Emit to parent component
        $this->dispatch('materialPicked', [
            'id' => $material->id,
            'field' => $this->fieldName,
            'value' => $material->{$this->fieldName}
        ]);
    }

    public function render()
    {
        return view('livewire.admin.raw-materials.material-search');
    }
}