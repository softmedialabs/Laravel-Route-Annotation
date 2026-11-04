<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Route Annotation Status
    |--------------------------------------------------------------------------
    |
    | Enables or disables scanning and registering annotated routes.
    |
    */
    'enabled' => env('ROUTE_ANNOTATION_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Controller Directories to Scan
    |--------------------------------------------------------------------------
    |
    | The directories where the library will scan for annotated controller classes.
    | Subdirectories are scanned recursively.
    |
    */
    'scan_paths' => [
        app_path('Http/Controllers'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Filename Patterns
    |--------------------------------------------------------------------------
    |
    | Pattern(s) used by Symfony Finder to match PHP files containing controllers.
    |
    */
    'patterns' => [
        '*Controller.php',
    ],

    /*
    |--------------------------------------------------------------------------
    | Excluded Paths
    |--------------------------------------------------------------------------
    |
    | Specific files or directory paths that should be skipped during scanning.
    |
    */
    'excluded_paths' => [
        //
    ],

    /*
    |--------------------------------------------------------------------------
    | Standalone Route Annotation Cache
    |--------------------------------------------------------------------------
    |
    | Location to store the compiled annotated route definitions cache file.
    | When Laravel's native route:cache is used, that takes precedence.
    |
    */
    'cache_path' => storage_path('framework/cache/routes-annotation.php'),
];
