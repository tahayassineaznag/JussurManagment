<?php

declare(strict_types=1);

return [
    'name' => env('APP_NAME', 'Jussur Management'),
    'env' => env('APP_ENV', 'local'),
    'url' => rtrim(env('APP_URL', 'http://localhost'), '/'),
    'db' => [
        'host' => env('DB_HOST', '127.0.0.1'),
        'port' => env('DB_PORT', '3306'),
        'database' => env('DB_DATABASE', 'jussur_management'),
        'username' => env('DB_USERNAME', 'root'),
        'password' => env('DB_PASSWORD', ''),
    ],
    'session_name' => env('SESSION_NAME', 'jussur_session'),
];
