<?php
/**
 * FILE-ID: FILE-MODEL-INSTITUTION-001
 * MODULE: MOD-M0-TENANT
 * PURPOSE: Represent one tenant institution.
 * DEPENDS_ON: FILE-DB-MIGRATION-TENANT-001
 * USED_BY: tenant context and institution services
 * ACCESS: backend-internal
 * DATA-CLASS: synthetic-personal
 */
namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsToMany;
use Illuminate\\Database\\Eloquent\\Relations\\HasMany;

class Institution extends Model
{
    protected $fillable = ['name', 'slug', 'status'];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->withPivot(['role', 'status'])
            ->withTimestamps();
    }

    public function groups(): HasMany
    {
        return $this->hasMany(Group::class);
    }
}