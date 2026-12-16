<?php

namespace App\Policies;

use App\Models\EmployeePosition;
use App\Models\User;

class EmployeePositionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view users');
    }

    public function view(User $user, EmployeePosition $position): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('edit users');
    }

    public function update(User $user, EmployeePosition $position): bool
    {
        return $user->hasPermissionTo('edit users');
    }

    public function delete(User $user, EmployeePosition $position): bool
    {
        return $user->hasPermissionTo('edit users');
    }
}
