<?php

namespace Database\Seeders\Roles;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Dashboard
            'view dashboard',
            'view reports',

            // Branches
            'view branches',
            'create branches',
            'edit branches',
            'delete branches',

            // Districts
            'view districts',
            'create districts',
            'edit districts',
            'delete districts',

            // Financial Years
            'view financial years',
            'create financial years',
            'edit financial years',
            'delete financial years',
            'close financial years',

            // Financial Periods
            'view financial periods',
            'create financial periods',
            'edit financial periods',
            'delete financial periods',

            // Annual Plans
            'view annual plans',
            'create annual plans',
            'edit annual plans',
            'delete annual plans',
            'submit annual plans',
            'approve annual plans',
            'reject annual plans',

            // Branch Plans
            'view branch plans',
            'create branch plans',
            'edit branch plans',
            'delete branch plans',
            'submit branch plans',
            'approve branch plans',
            'reject branch plans',

            // Daily Performances
            'view performances',
            'create performances',
            'edit performances',
            'delete performances',
            'submit performances',
            'approve performances',
            'reject performances',
            'verify performances',

            // KPI
            'view kpis',
            'create kpis',
            'edit kpis',
            'delete kpis',
            'assign kpis',
            'allocate kpis',

            // KPI allocation / employee assignment
            'view kpi allocations',
            'manage kpi allocations',

            // Daily performance reports
            'view daily performance reports',
            'submit daily performance',
            'approve daily performance as supervisor',
            'approve daily performance as district',
            'approve daily performance as hq',

            // Outlets (sub-branches)
            'view outlets',
            'manage outlets',

            // Settings
            'view settings',
            'edit settings',

            // Users
            'view users',
            'create users',
            'edit users',
            'delete users',

            // Export
            'export data',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Create roles and assign permissions
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $adminRole->givePermissionTo(Permission::all());

        // Root role: bypasses all policy/scope checks via User::hasPermissionTo() + Gate::before().
        $superAdminRole = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $superAdminRole->givePermissionTo(Permission::all());

        $managerRole = Role::firstOrCreate(['name' => 'manager', 'guard_name' => 'web']);
        $managerRole->givePermissionTo([
            'view dashboard',
            'view reports',
            'view branches',
            'view districts',
            'view financial years',
            'view financial periods',
            'view annual plans',
            'view branch plans',
            'view performances',
            'view kpis',
            'view users',
            'export data',
            'create annual plans',
            'edit annual plans',
            'submit annual plans',
            'create branch plans',
            'edit branch plans',
            'submit branch plans',
            'create performances',
            'edit performances',
            'view daily performance reports',
            'view kpi allocations',
            'view outlets',
        ]);

        $hqPerformanceManagerRole = Role::firstOrCreate(['name' => 'hq_performance_manager', 'guard_name' => 'web']);
        $hqPerformanceManagerRole->givePermissionTo([
            'view dashboard',
            'view reports',
            'view branches',
            'view districts',
            'view financial years',
            'view financial periods',
            'view annual plans',
            'view branch plans',
            'view performances',
            'view kpis',
            'view users',
            'export data',
            'create annual plans',
            'edit annual plans',
            'submit annual plans',
            'approve annual plans',
            'reject annual plans',
            'create branch plans',
            'edit branch plans',
            'submit branch plans',
            'approve branch plans',
            'reject branch plans',
            'approve performances',
            'reject performances',
            'assign kpis',
            'allocate kpis',
            'view kpi allocations',
            'manage kpi allocations',
            'view daily performance reports',
            'approve daily performance as supervisor',
            'approve daily performance as district',
            'approve daily performance as hq',
            'view outlets',
            'manage outlets',
        ]);

        $districtManagerRole = Role::firstOrCreate(['name' => 'district_manager', 'guard_name' => 'web']);
        $districtManagerRole->givePermissionTo([
            'view dashboard',
            'view reports',
            'view branches',
            'view districts',
            'view financial years',
            'view financial periods',
            'view annual plans',
            'view branch plans',
            'view performances',
            'view kpis',
            'export data',
            'approve branch plans',
            'reject branch plans',
            'approve performances',
            'reject performances',
            'verify performances',
            'allocate kpis',
            'view kpi allocations',
            'manage kpi allocations',
            'view daily performance reports',
            'approve daily performance as district',
            'view outlets',
        ]);

        $branchManagerRole = Role::firstOrCreate(['name' => 'branch_manager', 'guard_name' => 'web']);
        $branchManagerRole->givePermissionTo([
            'view dashboard',
            'view branches',
            'view performances',
            'create performances',
            'edit performances',
            'submit performances',
            'view reports',
            'assign kpis',
            'view kpi allocations',
            'view daily performance reports',
            'submit daily performance',
            'view outlets',
            'manage outlets',
        ]);

        $supervisorRole = Role::firstOrCreate(['name' => 'supervisor', 'guard_name' => 'web']);
        $supervisorRole->givePermissionTo([
            'view dashboard',
            'view branches',
            'view performances',
            'verify performances',
            'approve performances',
            'reject performances',
            'view reports',
            'view daily performance reports',
            'approve daily performance as supervisor',
        ]);

        $employeeRole = Role::firstOrCreate(['name' => 'employee', 'guard_name' => 'web']);
        $employeeRole->givePermissionTo([
            'view dashboard',
            'view performances',
            'create performances',
            'edit performances',
            'submit performances',
            'view daily performance reports',
            'submit daily performance',
        ]);

        $managementRole = Role::firstOrCreate(['name' => 'management', 'guard_name' => 'web']);
        $managementRole->givePermissionTo([
            'view dashboard',
            'view reports',
            'view branches',
            'view districts',
            'view financial years',
            'view financial periods',
            'view annual plans',
            'view branch plans',
            'view performances',
            'view kpis',
            'export data',
        ]);

        $viewerRole = Role::firstOrCreate(['name' => 'viewer', 'guard_name' => 'web']);
        $viewerRole->givePermissionTo([
            'view dashboard',
            'view branches',
            'view districts',
            'view financial years',
            'view financial periods',
            'view annual plans',
            'view branch plans',
            'view performances',
            'view kpis',
            'view reports',
        ]);

        $this->command->info('Roles and permissions created successfully.');
    }
}
