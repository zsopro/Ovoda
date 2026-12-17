<?php
/**
 * FILE-ID: FILE-CONFIG-AUTH-001
 * MODULE: MOD-M0-AUTH
 * PURPOSE: Configure the session guard and Eloquent user provider for server-side authentication.
 * DEPENDS_ON: FILE-MODEL-USER-001
 * USED_BY: Laravel authentication manager and tenant middleware
 * ACCESS: backend-internal
 * DATA-CLASS: synthetic-personal
 */
return [
    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,
];