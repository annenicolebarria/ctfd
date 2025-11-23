<?php

// Debug route to test product data
Route::get('/debug-product/{id}', function($id) {
    $product = App\Models\Product::find($id);
    
    if (!$product) {
        return response()->json(['error' => 'Product not found']);
    }
    
    return response()->json([
        'id' => $product->id,
        'name' => $product->product_name,
        'stock' => $product->product_stock,
        'stock_type' => gettype($product->product_stock),
        'status' => $product->product_status,
        'price' => $product->product_price
    ]);
});

