<?php

namespace App\Policies;

use App\Models\StateType;
use App\Models\User;

class StateTypePolicy
{

    public function viewAny(StateType $state_type): bool
    {
        return $state_type->checkPermissionTo('can-access StateType');
    }

    /**
     * Determine whether the admin can view the model.
     */
    public function view(User $user, StateType $state_type): bool
    {
        return $state_type->checkPermissionTo('view StateType');
    }

    /**
     * Determine whether the admin can create models.
     */
    public function create(StateType $state_type): bool
    {
        return $state_type->checkPermissionTo('create StateType');
    }

    /**
     * Determine whether the admin can update the model.
     */
    public function update(User $user, StateType $state_type): bool
    {
        return $state_type->checkPermissionTo('update StateType');
    }

    /**
     * Determine whether the admin can delete the model.
     */
    public function delete(User $user, StateType $state_type): bool
    {
        return $state_type->checkPermissionTo('delete StateType');
    }

    /**
     * Determine whether the admin can restore the model.
     */
    public function restore(User $user, StateType $state_type): bool
    {
        return $state_type->checkPermissionTo('restore StateType');
    }

    /**
     * Determine whether the admin can permanently delete the model.
     */
    public function forceDelete(User $user, StateType $state_type): bool
    {
        return $state_type->checkPermissionTo('force-delete StateType');
    }
}
