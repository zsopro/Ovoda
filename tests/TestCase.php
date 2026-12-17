<?php
/**
 * FILE-ID: FILE-TEST-BASE-001
 * MODULE: MOD-M0-TEST
 * PURPOSE: Shared base class for application feature tests.
 * DEPENDS_ON: FILE-BOOT-APP-001
 * USED_BY: all feature tests
 * ACCESS: test-only
 * DATA-CLASS: synthetic-personal
 */
namespace Tests;

use Illuminate\\Foundation\\Testing\\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    //
}