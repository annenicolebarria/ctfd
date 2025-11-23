<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class ClearProductsAndCategories extends Command
{
    protected $signature = 'clear:products-categories';
    protected $description = 'Remove all products and categories from the database';

    public function handle()
    {
        if ($this->confirm('Are you sure you want to remove all products and categories? This action cannot be undone.')) {
            $this->info('Starting removal process...');

            // Delete all products and their images
            $products = Product::all();
            $productCount = $products->count();
            
            $this->info("Found {$productCount} products to delete...");
            
            foreach ($products as $product) {
                if ($product->product_image) {
                    Storage::delete($product->product_image);
                }
                $product->delete();
            }
            
            $this->info('All products have been deleted.');

            // Delete all categories
            $categories = ProductCategory::all();
            $categoryCount = $categories->count();
            
            $this->info("Found {$categoryCount} categories to delete...");
            
            foreach ($categories as $category) {
                $category->delete();
            }
            
            $this->info('All categories have been deleted.');
            $this->info('Cleanup completed successfully!');
        } else {
            $this->info('Operation cancelled.');
        }
    }
} 