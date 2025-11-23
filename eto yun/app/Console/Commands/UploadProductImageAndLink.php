<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use App\Models\Product;

class UploadProductImageAndLink extends Command
{
    protected $signature = 'product:upload-image {image_path} {--product_id=}';
    protected $description = 'Upload an image to storage and link it to a product.';

    public function handle()
    {
        $imagePath = $this->argument('image_path');
        $productId = $this->option('product_id');

        if (!file_exists($imagePath)) {
            $this->error('Image file does not exist: ' . $imagePath);
            return 1;
        }

        $filename = basename($imagePath);
        $storagePath = 'public/product/images/' . $filename;

        // Copy the file to storage
        Storage::put($storagePath, file_get_contents($imagePath));
        $this->info('Image uploaded to: ' . $storagePath);

        // Find the product
        $product = $productId
            ? Product::find($productId)
            : Product::first();

        if (!$product) {
            $this->error('No product found to link the image.');
            return 1;
        }

        $product->product_image = $storagePath;
        $product->save();
        $this->info('Image linked to product: ' . $product->product_name . ' (ID: ' . $product->id . ')');
        return 0;
    }
} 