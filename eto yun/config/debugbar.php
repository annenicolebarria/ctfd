<?php

return [

    // Disable Debugbar globally
    'enabled' => false,

    // Hide empty tabs in the Debugbar
    'hide_empty_tabs' => true,

    // Exclude specific routes from Debugbar
    'except' => [
        'telescope*',
        'horizon*',
    ],

    // Disable storage options
    'storage' => [
        'enabled' => false,  // Disable storage for Debugbar data
        'open' => env('DEBUGBAR_OPEN_STORAGE'), // bool/callback.
        'driver' => 'file', // redis, file, pdo, socket, custom
        'path' => storage_path('debugbar'), // For file driver
        'connection' => null,   // Leave null for default connection (Redis/PDO)
        'provider' => '', // Instance of StorageInterface for custom driver
        'hostname' => '127.0.0.1', // Hostname to use with the "socket" driver
        'port' => 2304, // Port to use with the "socket" driver
    ],

    // Default editor for Debugbar
    'editor' => env('DEBUGBAR_EDITOR') ?: env('IGNITION_EDITOR', 'phpstorm'),

    // Remote path mapping (if using remote dev environments)
    'remote_sites_path' => env('DEBUGBAR_REMOTE_SITES_PATH'),
    'local_sites_path' => env('DEBUGBAR_LOCAL_SITES_PATH', env('IGNITION_LOCAL_SITES_PATH')),

    // Vendor files for syntax highlighting (set to false to disable)
    'include_vendors' => false,

    // Disable AJAX request capture
    'capture_ajax' => false,
    'add_ajax_timing' => false,
    'ajax_handler_auto_show' => false,
    'ajax_handler_enable_tab' => false,
    'defer_datasets' => false,

    // Disable error handler for deprecated warnings
    'error_handler' => false,

    // Disable Clockwork integration
    'clockwork' => false,

    // Disable Data Collectors
    'collectors' => [
        'phpinfo' => false,  // Php version
        'messages' => false,  // Messages
        'time' => false,  // Time Datalogger
        'memory' => false,  // Memory usage
        'exceptions' => false,  // Exception displayer
        'log' => false,  // Logs from Monolog (merged in messages if enabled)
        'db' => false,  // Show database (PDO) queries and bindings
        'views' => false,  // Views with their data
        'route' => false,  // Current route information
        'auth' => false,  // Display Laravel authentication status
        'gate' => false,  // Display Laravel Gate checks
        'session' => false,  // Display session data
        'symfony_request' => false,  // Only one can be enabled..
        'mail' => false,  // Catch mail messages
        'laravel' => false,  // Laravel version and environment
        'events' => false,  // All events fired
        'logs' => false,  // Add the latest log messages
        'files' => false,  // Show the included files
        'config' => false,  // Display config settings
        'cache' => false,  // Display cache events
        'models' => false,  // Display models
        'livewire' => false,  // Display Livewire (when available)
        'jobs' => false,  // Display dispatched jobs
        'pennant' => false,  // Display Pennant feature flags
    ],

    // Additional options for data collectors
    'options' => [
        'time' => [
            'memory_usage' => false,  // Calculated by subtracting memory start and end, it may be inaccurate
        ],
        'messages' => [
            'trace' => false,          // Trace the origin of the debug message
            'capture_dumps' => false, // Capture laravel `dump();` as message
        ],
        'memory' => [
            'reset_peak' => false,     // run memory_reset_peak_usage before collecting
            'with_baseline' => false,  // Set boot memory usage as memory peak baseline
            'precision' => 0,          // Memory rounding precision
        ],
        'auth' => [
            'show_name' => false,   // Hide the users name/email in the debugbar
            'show_guards' => false, // Hide the guards that are used
        ],
        'db' => [
            'with_params' => false,   // Render SQL with the parameters substituted
            'exclude_paths' => [],
            'backtrace' => false,   // Use a backtrace to find the origin of the query in your files.
            'backtrace_exclude_paths' => [],
            'timeline' => false,  // Add the queries to the timeline
            'duration_background' => false,   // Show shaded background on each query relative to how long it took to execute.
            'explain' => [
                'enabled' => false,
            ],
            'hints' => false,   // Show hints for common mistakes
            'show_copy' => false,    // Show copy button next to the query
            'slow_threshold' => false,   // Only track queries that last longer than this time in ms
            'memory_usage' => false,   // Show queries memory usage
            'soft_limit' => 100,      // After the soft limit, no parameters/backtrace are captured
            'hard_limit' => 500,      // After the hard limit, queries are ignored
        ],
        'mail' => [
            'timeline' => false,  // Add mails to the timeline
            'show_body' => false,
        ],
        'views' => [
            'timeline' => false,    // Add the views to the timeline
            'data' => false,        // True for all data, 'keys' for only names, false for no parameters
            'group' => 50,          // Group duplicate views
            'exclude_paths' => [],
        ],
        'route' => [
            'label' => false,  // Hide the route on bar
        ],
        'session' => [
            'hiddens' => [], // Hides sensitive values using array paths
        ],
        'symfony_request' => [
            'label' => false,  // Hide route on bar
            'hiddens' => [], // Hides sensitive values using array paths
        ],
        'events' => [
            'data' => false, // Collect events data, listeners
        ],
        'logs' => [
            'file' => null,  // Disable log file collection
        ],
        'cache' => [
            'values' => false, // Do not collect cache values
        ],
    ],

    // Disable injecting Debugbar into the response
    'inject' => false,

    // Custom route prefix for Debugbar
    'route_prefix' => '_debugbar',

    // Custom middleware for Debugbar routes
    'route_middleware' => [],

    // Debugbar route domain (set null to use the default domain)
    'route_domain' => null,

    // Debugbar theme
    'theme' => 'auto',

    // Limit backtrace stack for debug data
    'debug_backtrace_limit' => 50,
];
