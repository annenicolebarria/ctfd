<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;

class BackfillSOFs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'backfill:sofs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create SOFs for all orders that do not have one';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $orders = Order::doesntHave('salesHistory')->get();
        $count = 0;

        foreach ($orders as $order) {
            $order->createSalesHistory();
            $count++;
        }

        $this->info("Backfilled SOFs for {$count} orders.");
    }
}
