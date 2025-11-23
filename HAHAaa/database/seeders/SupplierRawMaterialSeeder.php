<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Supplier;
use App\Models\RawMaterial;

class SupplierRawMaterialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all suppliers and raw materials
        $suppliers = Supplier::all();
        $rawMaterials = RawMaterial::all();

        if ($suppliers->isEmpty() || $rawMaterials->isEmpty()) {
            $this->command->warn('No suppliers or raw materials found. Please run the respective seeders first.');
            return;
        }

        // Create relationships between suppliers and raw materials
        foreach ($suppliers as $supplier) {
            // Each supplier can supply 3-8 random raw materials
            $randomCount = rand(3, min(8, $rawMaterials->count()));
            $randomMaterials = $rawMaterials->random($randomCount);

            foreach ($randomMaterials as $material) {
                $supplier->rawMaterials()->attach($material->id, [
                    'unit_price' => rand(50, 5000) / 100, // Random price between 0.50 and 50.00
                    'unit' => $material->unit,
                    'minimum_order_quantity' => rand(1, 10),
                    'lead_time_days' => rand(1, 14),
                    'is_available' => true,
                    'notes' => 'Sample supplier relationship',
                ]);
            }
        }

        $this->command->info('Supplier-Raw Material relationships created successfully!');
    }
}