<?php

namespace App\Policies;

use App\Models\Outlet;
use App\Models\User;

class OutletPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view outlets');
    }

    public function view(User $user, Outlet $outlet): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('manage outlets');
    }

    public function update(User $user, Outlet $outlet): bool
    {
        return $user->hasPermissionTo('manage outlets');
    }

    public function delete(User $user, Outlet $outlet): bool
    {
        return $user->hasPermissionTo('manage outlets');
    }
}
