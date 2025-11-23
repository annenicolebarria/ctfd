<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RawMaterial;

class RawMaterialSeeder extends Seeder
{
    public function run()
    {
        $materials = [
            [
                'name' => 'Dental Porcelain Powder A1',
                'code' => 'PORC-001',
                'category' => 'Ceramic Material',
                'current_stock' => 12,
                'minimum_stock' => 5,
                'unit' => 'Bottles',
                'supplier' => 'S&P',
            ],
            [
                'name' => 'Feldspathic Porcelain Kit',
                'code' => 'PORC-002',
                'category' => 'Ceramic Material',
                'current_stock' => 8,
                'minimum_stock' => 3,
                'unit' => 'Kits',
                'supplier' => 'S&P',
            ],
            [
                'name' => 'Pressed Ceramic Ingots',
                'code' => 'PORC-003',
                'category' => 'Ceramic Material',
                'current_stock' => 20,
                'minimum_stock' => 10,
                'unit' => 'Pieces',
                'supplier' => 'S&P',
            ],
            [
                'name' => 'Porcelain Stain & Glaze Set',
                'code' => 'PORC-004',
                'category' => 'Finishing Material',
                'current_stock' => 5,
                'minimum_stock' => 2,
                'unit' => 'Sets',
                'supplier' => 'S&P',
            ],
            [
                'name' => 'Opaque Porcelain Paste',
                'code' => 'PORC-005',
                'category' => 'Ceramic Material',
                'current_stock' => 15,
                'minimum_stock' => 5,
                'unit' => 'Jars',
                'supplier' => 'S&P',
            ],
        ];

        foreach ($materials as $material) {
            RawMaterial::updateOrCreate(
                ['code' => $material['code']],
                $material
            );
        }
    }
} 