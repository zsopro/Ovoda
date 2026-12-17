<?php
/**
 * FILE-ID: FILE-TEST-API-HEALTH-001
 * MODULE: MOD-M0-TEST
 * PURPOSE: Verify the API liveness endpoint returns the expected contract.
 * DEPENDS_ON: FILE-API-HEALTH-001, FILE-TEST-BASE-001
 * USED_BY: CI and developer test suite
 * ACCESS: test-only
 * DATA-CLASS: none
 */
namespace Tests\\Feature;

use Tests\\TestCase;

class ApiHealthTest extends TestCase
{
    public function test_health_endpoint_returns_service_status(): void
    {
        $this->getJson('/api/health')
            ->assertOk()
            ->assertExactJson([
                'status' => 'ok',
                'service' => 'ovodakom-api',
                'version' => '0.1.0',
            ]);
    }
}