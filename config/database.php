<?php
/**
 * FILE-ID: FILE-CONFIG-DATABASE-001
 * MODULE: MOD-M0-CORE
 * PURPOSE: Central database connection configuration, PostgreSQL by default.
 * DEPENDS_ON: FILE-CONFIG-ENV-001
 * USED_BY: Laravel database manager and migrations
 * ACCESS: backend-internal
 * DATA-CLASS: none
 */
return [
    'default' => env('DB_CONNECTION', 'pgsql'),
    'connections' => [
        'pgsql' => [
            'driver' => 'pgsql',
            'url' => env('DATABASE_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '5432'),
            'database' => env('DB_DATABASE', 'ovodakom'),
            'username' => env('DB_USERNAME', 'ovodakom'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
            'search_path' => 'public',
            'sslmode' => env('DB_SSLMODE', 'prefer'),
        ],
    ],
    'migrations' => [
        'table' => 'migrations',
        'update_date_on_publish' => true,
    ],
];