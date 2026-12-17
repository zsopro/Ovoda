<?php
/**
 * FILE-ID: FILE-BOOT-PROVIDERS-001
 * MODULE: MOD-M0-CORE
 * PURPOSE: Central Laravel service-provider registration.
 * DEPENDS_ON: MOD-M0-CORE
 * USED_BY: FILE-BOOT-APP-001
 * ACCESS: backend-internal
 * DATA-CLASS: none
 */
return [
    App\\Providers\\AppServiceProvider::class,
];