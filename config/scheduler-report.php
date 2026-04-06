<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Enable UI & tracking
    |--------------------------------------------------------------------------
    */
    'enabled' => env('SCHEDULER_REPORT_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Dashboard URL path (without leading slash)
    |--------------------------------------------------------------------------
    */
    'path' => env('SCHEDULER_REPORT_PATH', 'scheduler-report'),

    /*
    |--------------------------------------------------------------------------
    | HTTP middleware for dashboard & API
    |--------------------------------------------------------------------------
    | Add "auth" (or your admin middleware) in production.
    */
    'middleware' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('SCHEDULER_REPORT_MIDDLEWARE', 'web'))
    ))),

    /*
    |--------------------------------------------------------------------------
    | UI
    |--------------------------------------------------------------------------
    | framework: "bootstrap" (default) or "tailwind"
    | theme_color: primary brand color (hex or CSS color)
    | Panel and full page use these for accents and buttons.
    */
    'ui' => [
        'framework' => env('SCHEDULER_REPORT_UI', 'bootstrap'),
        'theme_color' => env('SCHEDULER_REPORT_THEME', '#0d6efd'),
        'surface_color' => env('SCHEDULER_REPORT_SURFACE', '#f8f9fa'),
        'card_radius' => env('SCHEDULER_REPORT_RADIUS', '0.5rem'),
        /* When false, your layout must already load Bootstrap or Tailwind. */
        'include_assets' => filter_var(env('SCHEDULER_REPORT_INCLUDE_ASSETS', true), FILTER_VALIDATE_BOOL),
    ],

    /*
    |--------------------------------------------------------------------------
    | Run now
    |--------------------------------------------------------------------------
    | Only Artisan-backed tasks can be triggered from the UI. Closures are
    | shown as not runnable. Set allowed_environments to null for all envs.
    */
    'run_now' => [
        'enabled' => env('SCHEDULER_REPORT_RUN_NOW', true),
        'allowed_environments' => env('SCHEDULER_REPORT_RUN_NOW_ENVS')
            ? array_filter(array_map('trim', explode(',', (string) env('SCHEDULER_REPORT_RUN_NOW_ENVS'))))
            : null,
    ],

    /*
    |--------------------------------------------------------------------------
    | Cache
    |--------------------------------------------------------------------------
    | Stores last run, duration, failures, and "currently running" timestamps.
    */
    'cache' => [
        'store' => env('SCHEDULER_REPORT_CACHE_STORE'),
        'prefix' => env('SCHEDULER_REPORT_CACHE_PREFIX', 'scheduler_report'),
        'ttl_seconds' => (int) env('SCHEDULER_REPORT_CACHE_TTL', 86400 * 30),
    ],

];
