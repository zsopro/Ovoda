<?php
/**
 * FILE-ID: FILE-MW-TENANT-001
 * MODULE: MOD-M0-TENANT
 * PURPOSE: Resolve the active tenant only from an authenticated user's active membership.
 * DEPENDS_ON: FILE-SVC-TENANT-CONTEXT-001, FILE-MODEL-USER-001, FILE-MODEL-INSTITUTION-001
 * USED_BY: authenticated tenant-scoped API route groups
 * ACCESS: authenticated
 * DATA-CLASS: synthetic-personal
 */
namespace App\Http\Middleware;

use App\Support\TenantContext;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

final class ResolveTenantContext
{
    public function __construct(private readonly TenantContext $tenantContext)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $this->tenantContext->clear();

        $user = Auth::user();
        if ($user === null) {
            return new JsonResponse(['message' => 'Unauthenticated.'], 401);
        }

        $requestedId = $request->header('X-Institution-Id');
        if ($requestedId !== null && (! is_string($requestedId) || ! ctype_digit($requestedId) || (int) $requestedId < 1)) {
            return new JsonResponse(['message' => 'Invalid institution selection.'], 400);
        }

        $memberships = $user->institutions()
            ->wherePivot('status', 'active')
            ->where('institutions.status', 'active');

        if ($requestedId !== null) {
            $institution = (clone $memberships)
                ->where('institutions.id', (int) $requestedId)
                ->first();

            if ($institution === null) {
                return new JsonResponse(['message' => 'Institution access denied.'], 403);
            }
        } else {
            $available = $memberships->get();

            if ($available->isEmpty()) {
                return new JsonResponse(['message' => 'Institution access denied.'], 403);
            }

            if ($available->count() > 1) {
                return new JsonResponse(['message' => 'Select an institution using X-Institution-Id.'], 409);
            }

            $institution = $available->first();
        }

        $this->tenantContext->set($institution, (string) $institution->pivot->role);

        return $next($request);
    }
}
