<?php

declare(strict_types=1);

/**
 * Application Configuration
 */
return [
    'app' => [
        'name' => 'AVDers',
        'version' => '1.0.0',
        'debug' => true,
        'url' => 'http://localhost:8000',
        'timezone' => 'Europe/Istanbul',
        'locale' => 'tr',
    ],

    'database' => [
        'driver' => 'mysql',
        'host' => getenv('DB_HOST') ?: 'localhost',
        'port' => (int) (getenv('DB_PORT') ?: 3306),
        'database' => getenv('DB_NAME') ?: 'course_scheduler',
        'username' => getenv('DB_USER') ?: 'root',
        'password' => getenv('DB_PASS') ?: '',
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
    ],

    'scheduler' => [
        'max_results' => 100,
        'weights' => [
            'gap' => 0.30,
            'time_pref' => 0.25,
            'day_balance' => 0.20,
            'compactness' => 0.15,
            'morning' => 0.10,
        ],
    ],

    // Google OAuth Configuration
    // Get credentials from: https://console.cloud.google.com/
    'google' => [
        'client_id' => $_ENV['GOOGLE_CLIENT_ID'] ?? '',
        'client_secret' => $_ENV['GOOGLE_CLIENT_SECRET'] ?? '',
        'redirect_uri' => $_ENV['GOOGLE_REDIRECT_URI'] ?? 'http://localhost:8000/auth/google/callback',
    ],

    'supported_locales' => ['tr', 'en'],
];

