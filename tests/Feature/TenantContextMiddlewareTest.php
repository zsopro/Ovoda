<?php
/**
 * FILE-ID: FILE-TEST-TENANT-MIDDLEWARE-001
 * MODULE: MOD-M0-TEST
 * PURPOSE: Verify authenticated tenant resolution and cross-institution isolation.
 * DEPENDS_ON: FILE-MW-TENANT-001, FILE-SVC-TENANT-CONTEXT-001, FILE-DB-MIGRATION-TENANT-001
 * USED_BY: CI and developer test suite
 * ACCESS: test-only
 * DATA-CLASS: synthetic-personal
 */
namespace Tests\Feature;

use App\Http\Middleware\ResolveTenantContext;
use App\Models\Institution;
use App\Models\User;
use App\Support\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class TenantContextMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware(ResolveTenantContext::class)
            ->get('/_test/tenant-context', static fn () => response()->json([
                'institution_id' => app(TenantContext::class)->institutionId(),
                'role' => app(TenantContext::class)->role(),
            ]));
    }

    public function test_active_membership_resolves_tenant_and_role(): void
    {
        $user = User::create(['name' => 'Teszt Dolgozó', 'email' => 'worker-a@example.test', 'password' => 'test-password']);
        $institution = $this->institution('teszt-a');
        $user->institutions()->attach($institution->id, ['role' => 'teacher', 'status' => 'active']);

        $this->actingAs($user)->getJson('/_test/tenant-context')
            ->assertOk()
            ->assertExactJson(['institution_id' => $institution->id, 'role' => 'teacher']);
    }

    public function test_user_cannot_select_an_institution_without_membership(): void
    {
        $user = User::create(['name' => 'Teszt Dolgozó', 'email' => 'worker-b@example.test', 'password' => 'test-password']);
        $institution = $this->institution('idegen-ovoda');

        $this->actingAs($user)->withHeader('X-Institution-Id', (string) $institution->id)
            ->getJson('/_test/tenant-context')
            ->assertForbidden()
            ->assertJsonPath('message', 'Institution access denied.');
    }

    public function test_inactive_membership_is_rejected(): void
    {
        $user = User::create(['name' => 'Teszt Dolgozó', 'email' => 'inactive@example.test', 'password' => 'test-password']);
        $institution = $this->institution('inaktiv-tagsag');
        $user->institutions()->attach($institution->id, ['role' => 'teacher', 'status' => 'inactive']);

        $this->actingAs($user)->getJson('/_test/tenant-context')->assertForbidden();
    }

    public function test_multiple_active_memberships_require_explicit_selection(): void
    {
        $user = User::create(['name' => 'Teszt Vezető', 'email' => 'manager@example.test', 'password' => 'test-password']);
        $first = $this->institution('ovoda-a');
        $second = $this->institution('ovoda-b');
        $user->institutions()->attach([
            $first->id => ['role' => 'director', 'status' => 'active'],
            $second->id => ['role' => 'director', 'status' => 'active'],
        ]);

        $this->actingAs($user)->getJson('/_test/tenant-context')
            ->assertStatus(409)
            ->assertJsonPath('message', 'Select an institution using X-Institution-Id.');
    }

    public function test_user_can_select_one_of_their_active_institutions(): void
    {
        $user = User::create(['name' => 'Teszt Vezető', 'email' => 'manager-choice@example.test', 'password' => 'test-password']);
        $first = $this->institution('valaszthato-a');
        $second = $this->institution('valaszthato-b');
        $user->institutions()->attach([
            $first->id => ['role' => 'director', 'status' => 'active'],
            $second->id => ['role' => 'admin', 'status' => 'active'],
        ]);

        $this->actingAs($user)->withHeader('X-Institution-Id', (string) $second->id)
            ->getJson('/_test/tenant-context')
            ->assertOk()
            ->assertExactJson(['institution_id' => $second->id, 'role' => 'admin']);
    }

    public function test_inactive_institution_is_not_resolved_even_with_active_membership(): void
    {
        $user = User::create(['name' => 'Teszt Dolgozó', 'email' => 'closed@example.test', 'password' => 'test-password']);
        $institution = $this->institution('lezart-ovoda', 'inactive');
        $user->institutions()->attach($institution->id, ['role' => 'teacher', 'status' => 'active']);

        $this->actingAs($user)->getJson('/_test/tenant-context')->assertForbidden();
    }

    public function test_unauthenticated_request_is_rejected(): void
    {
        $this->getJson('/_test/tenant-context')->assertUnauthorized();
    }

    private function institution(string $slug, string $status = 'active'): Institution
    {
        return Institution::create(['name' => $slug, 'slug' => $slug, 'status' => $status]);
    }
}
