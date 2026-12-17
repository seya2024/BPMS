<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class ModelPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $resources = [
            'annual account plans' => ['view', 'create', 'edit', 'delete', 'submit', 'approve', 'reject'],
            'annual deposit plans' => ['view', 'create', 'edit', 'delete', 'submit', 'approve', 'reject'],
            'annual plans' => ['view', 'create', 'edit', 'delete', 'submit', 'approve', 'reject'],
            'banking types' => ['view', 'create', 'edit', 'delete'],
            'branch account plans' => ['view', 'create', 'edit', 'delete', 'submit', 'approve', 'reject'],
            'branch deposit plans' => ['view', 'create', 'edit', 'delete', 'submit', 'approve', 'reject'],
            'branches' => ['view', 'create', 'edit', 'delete'],
            'business segments' => ['view', 'create', 'edit', 'delete'],
            'daily account openings' => ['view', 'create', 'edit', 'delete', 'submit', 'approve', 'reject'],
            'daily account performances' => ['view', 'create', 'edit', 'delete', 'submit', 'approve', 'reject'],
            'daily deposit performances' => ['view', 'create', 'edit', 'delete', 'submit', 'approve', 'reject'],
            'daily foreign currency generations' => ['view', 'create', 'edit', 'delete', 'submit', 'approve', 'reject'],
            'daily performance reports' => ['view', 'create', 'edit', 'delete', 'submit', 'approve', 'reject'],
            'daily super app subscriptions' => ['view', 'create', 'edit', 'delete', 'submit', 'approve', 'reject'],
            'departments' => ['view', 'create', 'edit', 'delete'],
            'districts' => ['view', 'create', 'edit', 'delete'],
            'employee kpi assignments' => ['view', 'create', 'edit', 'delete', 'assign'],
            'employee positions' => ['view', 'create', 'edit', 'delete', 'assign'],
            'financial periods' => ['view', 'create', 'edit', 'delete', 'close'],
            'financial years' => ['view', 'create', 'edit', 'delete', 'close'],
            'job positions' => ['view', 'create', 'edit', 'delete'],
            'kpi allocations' => ['view', 'create', 'edit', 'delete', 'allocate', 'approve', 'reject'],
            'kpi categories' => ['view', 'create', 'edit', 'delete'],
            'kpis' => ['view', 'create', 'edit', 'delete', 'assign', 'allocate'],
            'outlets' => ['view', 'create', 'edit', 'delete'],
            'performance rating scales' => ['view', 'create', 'edit', 'delete'],
            'permissions' => ['view', 'create', 'edit', 'delete', 'assign'],
            'position kpi templates' => ['view', 'create', 'edit', 'delete', 'assign'],
            'user groups' => ['view', 'create', 'edit', 'delete', 'assign permissions', 'add members', 'remove members'],
            'users' => ['view', 'create', 'edit', 'delete'],
            'roles' => ['view', 'create', 'edit', 'delete', 'assign permissions'],
        ];

        foreach ($resources as $resource => $actions) {
            foreach ($actions as $action) {
                Permission::firstOrCreate([
                    'name' => "{$action} {$resource}",
                    'guard_name' => 'web',
                ]);
            }
        }

        // Ensure super_admin/admin keep full access
        foreach (['super_admin', 'admin'] as $roleName) {
            $role = \Spatie\Permission\Models\Role::where('name', $roleName)->where('guard_name', 'web')->first();
            if ($role) {
                $role->givePermissionTo(Permission::all());
            }
        }

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
