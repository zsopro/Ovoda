<?php
/**
 * FILE-ID: FILE-CORE-PROVIDER-001
 * MODULE: MOD-M0-CORE
 * PURPOSE: Application-level dependency registration.
 * DEPENDS_ON: FILE-SVC-TENANT-CONTEXT-001, MOD-M0-CORE
 * USED_BY: Laravel application container
 * ACCESS: backend-internal
 * DATA-CLASS: none
 */
namespace App\Providers;

use App\Support\TenantContext;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(TenantContext::class, static fn (): TenantContext => new TenantContext());
    }

    public function boot(): void
    {
        //
    }
}