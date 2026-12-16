<?php

namespace App\Policies;

use App\Models\KpiAllocation;
use App\Models\User;

class KpiAllocationPolicy
{
    public function viewAny(User $user): bool { return $user->hasPermissionTo('view kpi allocations') || $user->hasPermissionTo('manage kpi allocations'); }
    public function view(User $user, KpiAllocation $model): bool { return $this->viewAny($user); }
    public function create(User $user): bool { return $user->hasPermissionTo('manage kpi allocations'); }
    public function update(User $user, KpiAllocation $model): bool { return $user->hasPermissionTo('manage kpi allocations'); }
    public function delete(User $user, KpiAllocation $model): bool { return $user->hasPermissionTo('manage kpi allocations'); }
}
