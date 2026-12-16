<?php

namespace App\Policies;

use App\Models\EmployeeKpiAssignment;
use App\Models\User;

class EmployeeKpiAssignmentPolicy
{
    public function viewAny(User $user): bool { return $user->hasPermissionTo('view kpi allocations') || $user->hasPermissionTo('manage kpi allocations'); }
    public function view(User $user, EmployeeKpiAssignment $model): bool { return $this->viewAny($user); }
    public function create(User $user): bool { return $user->hasPermissionTo('manage kpi allocations'); }
    public function update(User $user, EmployeeKpiAssignment $model): bool { return $user->hasPermissionTo('manage kpi allocations'); }
    public function delete(User $user, EmployeeKpiAssignment $model): bool { return $user->hasPermissionTo('manage kpi allocations'); }
}
