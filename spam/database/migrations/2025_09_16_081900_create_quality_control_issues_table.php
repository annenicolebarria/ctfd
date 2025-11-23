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
        Schema::create('quality_control_issues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('issue_type'); // 'cancellation', 'defect', 'feedback', 'complaint'
            $table->string('category'); // 'product_quality', 'shipping', 'packaging', 'customer_service', 'other'
            $table->text('description');
            $table->text('reason')->nullable(); // Specific reason for cancellation
            $table->json('images')->nullable(); // Array of image paths
            $table->string('severity')->default('medium'); // 'low', 'medium', 'high', 'critical'
            $table->string('status')->default('open'); // 'open', 'investigating', 'resolved', 'closed'
            $table->text('resolution_notes')->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quality_control_issues');
    }
};
