<?php

namespace App\Console\Commands;

use App\Services\StockMonitoringService;
use Illuminate\Console\Command;

class CheckLowStock extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stock:check-low';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for low stock products and send notifications to suppliers';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for low stock products...');

        $stockService = new StockMonitoringService();
        $lowStockCount = $stockService->checkLowStockProducts();

        if ($lowStockCount > 0) {
            $this->info("Found {$lowStockCount} products with low stock. Notifications sent to suppliers.");
        } else {
            $this->info('No low stock products found.');
        }

        return Command::SUCCESS;
    }
}