<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionCodeSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $modules = [
            'dashboard' => ['label' => 'Dashboard', 'actions' => ['view']],
            'report' => ['label' => 'Report', 'actions' => ['view', 'export']],
            'branch' => ['label' => 'Branch', 'actions' => ['view', 'create', 'edit', 'delete']],
            'district' => ['label' => 'District', 'actions' => ['view', 'create', 'edit', 'delete']],
            'financial_year' => ['label' => 'Financial Year', 'actions' => ['view', 'create', 'edit', 'delete', 'close']],
            'financial_period' => ['label' => 'Financial Period', 'actions' => ['view', 'create', 'edit', 'delete', 'close']],
            'annual_plan' => ['label' => 'Annual Plan', 'actions' => ['view', 'create', 'edit', 'delete', 'submit', 'approve', 'reject']],
            'branch_plan' => ['label' => 'Branch Plan', 'actions' => ['view', 'create', 'edit', 'delete', 'submit', 'approve', 'reject']],
            'annual_account_plan' => ['label' => 'Annual Account Plan', 'actions' => ['view', 'create', 'edit', 'delete', 'submit', 'approve', 'reject']],
            'annual_deposit_plan' => ['label' => 'Annual Deposit Plan', 'actions' => ['view', 'create', 'edit', 'delete', 'submit', 'approve', 'reject']],
            'branch_account_plan' => ['label' => 'Branch Account Plan', 'actions' => ['view', 'create', 'edit', 'delete', 'submit', 'approve', 'reject']],
            'branch_deposit_plan' => ['label' => 'Branch Deposit Plan', 'actions' => ['view', 'create', 'edit', 'delete', 'submit', 'approve', 'reject']],
            'daily_performance' => ['label' => 'Daily Performance', 'actions' => ['view', 'create', 'edit', 'delete', 'submit', 'approve', 'reject', 'verify']],
            'daily_performance_report' => ['label' => 'Daily Performance Report', 'actions' => ['view', 'create', 'edit', 'delete', 'submit', 'approve', 'reject']],
            'daily_account_opening' => ['label' => 'Daily Account Opening', 'actions' => ['view', 'create', 'edit', 'delete', 'submit', 'approve', 'reject']],
            'daily_account_performance' => ['label' => 'Daily Account Performance', 'actions' => ['view', 'create', 'edit', 'delete', 'submit', 'approve', 'reject']],
            'daily_deposit_performance' => ['label' => 'Daily Deposit Performance', 'actions' => ['view', 'create', 'edit', 'delete', 'submit', 'approve', 'reject']],
            'daily_fcy_generation' => ['label' => 'Daily FCY Generation', 'actions' => ['view', 'create', 'edit', 'delete', 'submit', 'approve', 'reject']],
            'daily_super_app_subscription' => ['label' => 'Daily Super App Subscription', 'actions' => ['view', 'create', 'edit', 'delete', 'submit', 'approve', 'reject']],
            'kpi' => ['label' => 'KPI', 'actions' => ['view', 'create', 'edit', 'delete', 'assign', 'allocate']],
            'kpi_category' => ['label' => 'KPI Category', 'actions' => ['view', 'create', 'edit', 'delete']],
            'kpi_allocation' => ['label' => 'KPI Allocation', 'actions' => ['view', 'create', 'edit', 'delete', 'allocate', 'approve', 'reject']],
            'employee_kpi_assignment' => ['label' => 'Employee KPI Assignment', 'actions' => ['view', 'create', 'edit', 'delete', 'assign']],
            'position_kpi_template' => ['label' => 'Position KPI Template', 'actions' => ['view', 'create', 'edit', 'delete', 'assign']],
            'outlet' => ['label' => 'Outlet', 'actions' => ['view', 'create', 'edit', 'delete']],
            'user' => ['label' => 'User', 'actions' => ['view', 'create', 'edit', 'delete']],
            'user_group' => ['label' => 'User Group', 'actions' => ['view', 'create', 'edit', 'delete', 'assign_permission', 'add_member', 'remove_member']],
            'role' => ['label' => 'Role', 'actions' => ['view', 'create', 'edit', 'delete', 'assign_permission']],
            'permission' => ['label' => 'Permission', 'actions' => ['view', 'create', 'edit', 'delete', 'assign']],
            'job_position' => ['label' => 'Job Position', 'actions' => ['view', 'create', 'edit', 'delete']],
            'employee_position' => ['label' => 'Employee Position', 'actions' => ['view', 'create', 'edit', 'delete', 'assign']],
            'department' => ['label' => 'Department', 'actions' => ['view', 'create', 'edit', 'delete']],
            'business_segment' => ['label' => 'Business Segment', 'actions' => ['view', 'create', 'edit', 'delete']],
            'banking_type' => ['label' => 'Banking Type', 'actions' => ['view', 'create', 'edit', 'delete']],
            'performance_rating_scale' => ['label' => 'Performance Rating Scale', 'actions' => ['view', 'create', 'edit', 'delete']],
            'setting' => ['label' => 'Setting', 'actions' => ['view', 'edit']],
        ];

        $actionLabels = [
            'view' => 'View',
            'create' => 'Create',
            'edit' => 'Update',
            'delete' => 'Delete',
            'submit' => 'Submit',
            'approve' => 'Approve',
            'reject' => 'Reject',
            'verify' => 'Verify',
            'assign' => 'Assign',
            'allocate' => 'Allocate',
            'close' => 'Close',
            'export' => 'Export',
            'assign_permission' => 'Assign Permission',
            'add_member' => 'Add Member',
            'remove_member' => 'Remove Member',
        ];

        foreach ($modules as $code => $config) {
            foreach ($config['actions'] as $action) {
                $name = $code . '.' . $action; // code
                $display = $config['label'] . ' ' . ($actionLabels[$action] ?? ucwords(str_replace('_', ' ', $action)));

                Permission::query()->updateOrCreate(
                    ['name' => $name, 'guard_name' => 'web'],
                    ['display_name' => $display]
                );
            }
        }

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    }
}

