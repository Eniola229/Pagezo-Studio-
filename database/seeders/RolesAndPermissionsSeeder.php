<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public const PERMISSIONS = [
        'dashboard.view', 'customers.view', 'customers.suspend', 'customers.manage',
        'support.reply', 'support.manage', 'admins.invite', 'admins.manage',
        'content.manage', 'media.manage', 'languages.manage', 'legal.manage',
        'settings.manage', 'branding.manage', 'audit.view',
        // Used by later phases (seeded now so roles are complete from the start).
        'payments.view', 'payments.refund', 'plans.edit', 'features.manage', 'ai.manage', 'ai.view_logs',
        'usage.manage', 'catalogs.manage', 'newsletters.send', 'reports.view', 'moderation.manage',
        'webhooks.view', 'tracking.manage', 'growth.manage',
    ];

    public const ROLES = [
        'Finance' => ['dashboard.view', 'customers.view', 'customers.manage', 'webhooks.view', 'payments.view', 'payments.refund', 'plans.edit', 'reports.view'],
        'Support' => ['dashboard.view', 'customers.view', 'customers.suspend', 'support.reply', 'support.manage', 'moderation.manage'],
        'Marketing' => ['dashboard.view', 'content.manage', 'media.manage', 'languages.manage', 'newsletters.send', 'growth.manage', 'reports.view', 'tracking.manage'],
        'AI Manager' => ['dashboard.view', 'ai.manage', 'ai.view_logs', 'usage.manage', 'catalogs.manage', 'features.manage'],
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (self::PERMISSIONS as $name) {
            Permission::query()->firstOrCreate(['name' => $name, 'guard_name' => 'admin']);
        }

        // Super Admin has no explicit permissions: the Gate::before rule grants everything.
        Role::query()->firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'admin']);

        foreach (self::ROLES as $roleName => $permissions) {
            $role = Role::query()->firstOrCreate(['name' => $roleName, 'guard_name' => 'admin']);
            // Only set the defaults when the role is new, so edits made later are never overwritten.
            if ($role->wasRecentlyCreated) {
                $role->syncPermissions($permissions);
            }
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
