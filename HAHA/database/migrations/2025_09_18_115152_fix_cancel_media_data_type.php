<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Fix cancel_media data that might be stored as JSON strings
        $orders = \App\Models\Order::whereNotNull('cancel_media')->get();
        
        foreach ($orders as $order) {
            if (is_string($order->cancel_media)) {
                // If it's a string, decode it and save as proper JSON
                $decoded = json_decode($order->cancel_media, true);
                if (is_array($decoded)) {
                    $order->cancel_media = $decoded;
                    $order->save();
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
