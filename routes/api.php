<?php
/**
 * FILE-ID: FILE-API-HEALTH-001
 * MODULE: MOD-M0-CORE
 * PURPOSE: Expose a non-sensitive API liveness endpoint.
 * DEPENDS_ON: FILE-BOOT-APP-001
 * USED_BY: deployment checks, web and mobile clients
 * ACCESS: public-read
 * DATA-CLASS: none
 */
use Illuminate\\Support\\Facades\\Route;

Route::get('/health', static fn () => response()->json([
    'status' => 'ok',
    'service' => 'ovodakom-api',
    'version' => '0.1.0',
]));