<?php
/**
 * FILE-ID: FILE-CORE-PROVIDER-001
 * MODULE: MOD-M0-CORE
 * PURPOSE: Application-level dependency registration.
 * DEPENDS_ON: MOD-M0-CORE
 * USED_BY: Laravel application container
 * ACCESS: backend-internal
 * DATA-CLASS: none
 */
namespace App\\Providers;

use Illuminate\\Support\\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        //
    }
}