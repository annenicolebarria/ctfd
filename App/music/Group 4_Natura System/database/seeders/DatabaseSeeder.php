<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // First create roles and permissions
        $this->call([
            AdminSeeder::class,
        ]);

        // Then create other data
        \App\Models\ProductCategory::factory(12)->create();
        \App\Models\Product::factory(500)->create();

        // \App\Models\User::factory(10)->create();
        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $this->call([
            AdminSeeder::class,
            TestimonialsSeeder::class,
            // ...
        ]);

        $this->call(RawMaterialSeeder::class);
    }
}
