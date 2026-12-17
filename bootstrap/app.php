<?php
/**
 * FILE-ID: FILE-BOOT-APP-001
 * MODULE: MOD-M0-CORE
 * PURPOSE: Application bootstrap and route registration.
 * DEPENDS_ON: MOD-M0-CORE, FILE-MW-TENANT-001
 * USED_BY: FILE-BOOT-ARTISAN-001, FILE-HTTP-INDEX-001
 * ACCESS: backend-internal
 * DATA-CLASS: none
 */
use App\Http\Middleware\ResolveTenantContext;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'tenant' => ResolveTenantContext::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();