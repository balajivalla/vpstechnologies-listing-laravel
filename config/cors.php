<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    */

    // Only API routes (never web.php / Blade)
    'paths' => [
        'api/*',
        'login',
        'logout',
        'forgot-password',
        'reset-password',
        'sanctum/csrf-cookie',
        ],

    // Allow your Next.js frontend
    'allowed_origins' => [
        'http://localhost:3000',
        // 'https://example.com',        // production Next.js
    ],

    'allowed_origins_patterns' => [],

    // Allow all HTTP methods
    'allowed_methods' => ['*'],

    // Allow all headers
    'allowed_headers' => ['*'],

     'supports_credentials' => true,

    // Headers exposed to the browser
    'exposed_headers' => [],

    // Required if you ever use cookies / Sanctum
    'supports_credentials' => true,

    // Cache preflight response (seconds)
    'max_age' => 0,
];