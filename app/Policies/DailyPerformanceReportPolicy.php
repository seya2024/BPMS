<?php

namespace App\Policies;

use App\Models\DailyPerformanceReport;
use App\Models\Outlet;
use App\Models\User;

class DailyPerformanceReportPolicy
{
    protected function outletIdsFor(User $user): array
    {
        if (! $user->branch_id) {
            return [];
        }

        return Outlet::query()->forBranch($user->branch_id)->pluck('id')->all();
    }

    protected function sameScope(User $user, DailyPerformanceReport $report): bool
    {
        if ($user->isRoot() || $user->hasAnyRole(['hq_performance_manager', 'manager', 'management'])) {
            return true;
        }

        if ($user->hasRole('district_manager')) {
            return (bool) ($user->district_id && $user->district_id === $report->district_id);
        }

        // Outlet users are tied to their outlet (a sub-branch with the main branch code).
        if ($user->working_unit_type === 'Outlet' || $user->outlet_id) {
            return $report->outlet_id === $user->outlet_id || $report->employee_id === $user->id;
        }

        if ($user->branch_id) {
            return $report->branch_id === $user->branch_id
                || ($report->outlet_id && in_array($report->outlet_id, $this->outletIdsFor($user), true));
        }

        return $report->employee_id === $user->id;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view daily performance reports');
    }

    public function view(User $user, DailyPerformanceReport $report): bool
    {
        return $this->viewAny($user) && $this->sameScope($user, $report);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('submit daily performance');
    }

    public function update(User $user, DailyPerformanceReport $report): bool
    {
        return $user->hasPermissionTo('submit daily performance')
            && ($user->isRoot() || $user->id === $report->employee_id)
            && in_array($report->status, ['draft', 'rejected_by_supervisor', 'rejected_by_district'], true);
    }

    public function delete(User $user, DailyPerformanceReport $report): bool
    {
        return $user->hasPermissionTo('submit daily performance')
            && ($user->isRoot() || $user->id === $report->employee_id)
            && $report->status === 'draft';
    }

    public function approveAsSupervisor(User $user, DailyPerformanceReport $report): bool
    {
        return $user->hasPermissionTo('approve daily performance as supervisor')
            && $user->id !== $report->employee_id
            && ($user->isRoot() || $report->supervisor_id === $user->id)
            && $this->sameScope($user, $report)
            && $report->status === 'pending_supervisor';
    }

    public function approveAsDistrict(User $user, DailyPerformanceReport $report): bool
    {
        return $user->hasPermissionTo('approve daily performance as district')
            && $user->id !== $report->employee_id
            && $this->sameScope($user, $report)
            && $report->status === 'pending_district';
    }

    public function approveAsHq(User $user, DailyPerformanceReport $report): bool
    {
        return $user->hasPermissionTo('approve daily performance as hq')
            && $user->id !== $report->employee_id
            && $report->status === 'pending_hq';
    }
}
