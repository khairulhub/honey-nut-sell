<?php

return [

    'default' => env('SESSION_DRIVER', 'database'),

    'connections' => [

        'database' => [
            'table' => 'sessions',
            'connection' => null,
            'expire_on_close' => false,
            'lottery' => [2, 100],
            'cookie' => 'laravel_session',
            'path' => '/',
            'domain' => env('SESSION_DOMAIN'),
            'secure' => env('SESSION_SECURE_COOKIE'),
            'http_only' => true,
            'same_site' => 'lax',
            'encrypt' => false,
        ],

        'file' => [
            'driver' => 'file',
            'path' => storage_path('framework/sessions'),
            'lottery' => [2, 100],
            'cookie' => 'laravel_session',
            'path' => '/',
            'domain' => env('SESSION_DOMAIN'),
            'secure' => env('SESSION_SECURE_COOKIE'),
            'http_only' => true,
            'same_site' => 'lax',
            'encrypt' => false,
        ],

        'cookie' => [
            'driver' => 'cookie',
            'connection' => null,
            'expire_on_close' => false,
            'lottery' => [2, 100],
            'cookie' => 'laravel_session',
            'path' => '/',
            'domain' => env('SESSION_DOMAIN'),
            'secure' => env('SESSION_SECURE_COOKIE'),
            'http_only' => true,
            'same_site' => 'lax',
            'encrypt' => false,
        ],

    ],

    'lifetime' => env('SESSION_LIFETIME', 120),

    'expire_on_close' => env('SESSION_EXPIRE_ON_CLOSE', false),

    'encrypt' => env('SESSION_ENCRYPT', false),

    'lottery' => [2, 100],

    'cookie' => env('SESSION_COOKIE', 'laravel_session'),

    'path' => env('SESSION_PATH', '/'),

    'domain' => env('SESSION_DOMAIN'),

    'secure' => env('SESSION_SECURE_COOKIE'),

    'http_only' => env('SESSION_HTTP_ONLY', true),

    'same_site' => env('SESSION_SAME_SITE', 'lax'),

];
