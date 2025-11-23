<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ResetTableIds extends Command
{
    protected $signature = 'reset:table-ids';
    protected $description = 'Reset auto-increment IDs for products and categories tables';

    public function handle()
    {
        if ($this->confirm('Are you sure you want to reset the auto-increment IDs? This action cannot be undone.')) {
            $this->info('Starting ID reset process...');

            $connection = DB::getDriverName();

            if ($connection === 'mysql') {
                DB::statement('ALTER TABLE products AUTO_INCREMENT = 1');
                $this->info('Products table ID reset to 1 (MySQL)');
                DB::statement('ALTER TABLE product_categories AUTO_INCREMENT = 1');
                $this->info('Categories table ID reset to 1 (MySQL)');
            } elseif ($connection === 'sqlite') {
                DB::statement("DELETE FROM sqlite_sequence WHERE name='products'");
                $this->info('Products table ID reset to 1 (SQLite)');
                DB::statement("DELETE FROM sqlite_sequence WHERE name='product_categories'");
                $this->info('Categories table ID reset to 1 (SQLite)');
            } else {
                $this->error('Unsupported database driver: ' . $connection);
                return;
            }

            $this->info('ID reset completed successfully!');
        } else {
            $this->info('Operation cancelled.');
        }
    }
} 