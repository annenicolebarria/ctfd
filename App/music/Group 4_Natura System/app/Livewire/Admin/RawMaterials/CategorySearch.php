<?php

namespace App\Livewire\Admin\RawMaterials;

use Livewire\Component;

class CategorySearch extends Component
{
    public string $query = '';
    public array $results = [];
    public ?string $selectedCategory = null;

    // Predefined categories
    const CATEGORIES = [
        'Ceramic Material',
        'Metal Alloys',
        'Composite Resins',
        'Acrylic Resins',
        'Glass Ionomer Cements',
        'Zirconia',
        'Amalgam',
        'Provisional/Temporary Materials',
        'Finishing & Polishing'
    ];

    public function updatedQuery()
    {
        $q = trim($this->query);
        if ($q === '') {
            $this->results = [];
            return;
        }

        $this->results = array_filter(self::CATEGORIES, function($category) use ($q) {
            return stripos($category, $q) !== false;
        });
    }

    public function pick($category)
    {
        $this->selectedCategory = $category;
        $this->query = $category;
        $this->results = [];
        
        // Emit to parent component
        $this->dispatch('categoryPicked', [
            'category' => $category
        ]);
    }

    public function render()
    {
        return view('livewire.admin.raw-materials.category-search');
    }
}