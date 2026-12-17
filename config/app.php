<?php
/**
 * FILE-ID: FILE-CONFIG-APP-001
 * MODULE: MOD-M0-CORE
 * PURPOSE: Core application identity, locale and encryption settings.
 * DEPENDS_ON: FILE-CONFIG-ENV-001
 * USED_BY: Laravel application runtime
 * ACCESS: backend-internal
 * DATA-CLASS: none
 */
return [
    'name' => env('APP_NAME', 'OvodaKom'),
    'env' => env('APP_ENV', 'production'),
    'debug' => (bool) env('APP_DEBUG', false),
    'url' => env('APP_URL', 'http://localhost'),
    'timezone' => 'Europe/Budapest',
    'locale' => 'hu',
    'fallback_locale' => 'en',
    'faker_locale' => 'hu_HU',
    'cipher' => 'AES-256-CBC',
    'key' => env('APP_KEY'),
    'previous_keys' => array_filter(explode(',', (string) env('APP_PREVIOUS_KEYS', ''))),
    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],
];