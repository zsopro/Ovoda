<?php
/**
 * FILE-ID: FILE-MODEL-USER-001
 * MODULE: MOD-M0-AUTH
 * PURPOSE: Represent an authenticated platform user and institution memberships.
 * DEPENDS_ON: FILE-DB-MIGRATION-TENANT-001
 * USED_BY: authentication and authorization services
 * ACCESS: backend-internal
 * DATA-CLASS: synthetic-personal
 */
namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;
use Illuminate\\Foundation\\Auth\\User as Authenticatable;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function institutions(): BelongsToMany
    {
        return $this->belongsToMany(Institution::class)
            ->withPivot(['role', 'status'])
            ->withTimestamps();
    }
}