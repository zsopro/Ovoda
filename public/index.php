<?php
/**
 * FILE-ID: FILE-HTTP-INDEX-001
 * MODULE: MOD-M0-CORE
 * PURPOSE: Handle incoming HTTP requests through Laravel.
 * DEPENDS_ON: FILE-BOOT-APP-001
 * USED_BY: web server
 * ACCESS: public-entrypoint
 * DATA-CLASS: none
 */
use Illuminate\\Http\\Request;

define('LARAVEL_START', microtime(true));

if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());