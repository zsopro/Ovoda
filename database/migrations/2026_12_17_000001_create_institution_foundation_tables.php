<?php
/**
 * FILE-ID: FILE-DB-MIGRATION-TENANT-001
 * MODULE: MOD-M0-TENANT
 * PURPOSE: Create institutions, users, memberships and tenant-owned groups.
 * DEPENDS_ON: MOD-M0-CORE
 * USED_BY: MOD-M0-TENANT, MOD-M0-AUTH, MOD-M0-AUTHZ
 * ACCESS: backend-migration-only
 * DATA-CLASS: synthetic-personal
 */
use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('institutions', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 160);
            $table->string('slug', 100)->unique();
            $table->string('status', 20)->default('active');
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 160);
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('institution_user', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('institution_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role', 40);
            $table->string('status', 20)->default('active');
            $table->timestamps();
            $table->unique(['institution_id', 'user_id']);
            $table->index(['user_id', 'status']);
        });

        Schema::create('groups', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('institution_id')->constrained()->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('status', 20)->default('active');
            $table->timestamps();
            $table->unique(['institution_id', 'name']);
            $table->index(['institution_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('groups');
        Schema::dropIfExists('institution_user');
        Schema::dropIfExists('users');
        Schema::dropIfExists('institutions');
    }
};