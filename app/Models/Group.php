<?php
/**
 * FILE-ID: FILE-MODEL-GROUP-001
 * MODULE: MOD-M0-TENANT
 * PURPOSE: Represent a group owned by exactly one institution.
 * DEPENDS_ON: FILE-MODEL-INSTITUTION-001, FILE-DB-MIGRATION-TENANT-001
 * USED_BY: group services and later child assignments
 * ACCESS: backend-internal
 * DATA-CLASS: synthetic-personal
 */
namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;

class Group extends Model
{
    protected $fillable = ['institution_id', 'name', 'status'];

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }
}