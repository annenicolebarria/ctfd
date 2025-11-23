<?php

namespace App\Providers;

use App\Helpers\StringHelper;
use Illuminate\Support\ServiceProvider;

class HelperServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Register the StringHelper as a global helper
        if (!function_exists('str_limit')) {
            function str_limit($value, $limit = 100, $end = '...')
            {
                return StringHelper::limit($value, $limit, $end);
            }
        }
        
        if (!function_exists('str_words')) {
            function str_words($value, $words = 100, $end = '...')
            {
                return StringHelper::words($value, $words, $end);
            }
        }
        
        // Override the Str::limit method globally
        \Illuminate\Support\Str::macro('limit', function ($value, $limit = 100, $end = '...') {
            return StringHelper::limit($value, $limit, $end);
        });
    }
}
