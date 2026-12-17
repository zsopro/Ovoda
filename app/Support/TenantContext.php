<?php
/**
 * FILE-ID: FILE-SVC-TENANT-CONTEXT-001
 * MODULE: MOD-M0-TENANT
 * PURPOSE: Hold the institution and membership role resolved for the current request.
 * DEPENDS_ON: FILE-MODEL-INSTITUTION-001
 * USED_BY: FILE-MW-TENANT-001 and tenant-scoped backend services
 * ACCESS: backend-internal
 * DATA-CLASS: synthetic-personal
 */
namespace App\Support;

use App\Models\Institution;
use LogicException;

final class TenantContext
{
    private ?Institution $institution = null;
    private ?string $role = null;

    public function set(Institution $institution, string $role): void
    {
        $this->institution = $institution;
        $this->role = $role;
    }

    public function clear(): void
    {
        $this->institution = null;
        $this->role = null;
    }

    public function isResolved(): bool
    {
        return $this->institution !== null;
    }

    public function institution(): Institution
    {
        return $this->institution
            ?? throw new LogicException('Tenant context has not been resolved.');
    }

    public function institutionId(): int
    {
        return (int) $this->institution()->getKey();
    }

    public function role(): ?string
    {
        return $this->role;
    }
}
