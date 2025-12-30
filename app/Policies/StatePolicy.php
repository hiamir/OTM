<?php

namespace App\Policies;

use App\Models\State;
use App\Models\User;
use App\Traits\SpatieAccess;
use Illuminate\Auth\Access\Response;

class StatePolicy
{
    public function viewAny(State $state): bool
    {
        return $state->checkPermissionTo('can-access State');
    }

    /**
     * Determine whether the admin can view the model.
     */
    public function view(User $user, State $state): bool
    {
        return $state->checkPermissionTo('view State');
    }

    /**
     * Determine whether the admin can create models.
     */
    public function create(State $state): bool
    {
        return $state->checkPermissionTo('create State');
    }

    /**
     * Determine whether the admin can update the model.
     */
    public function update(User $user, State $state): bool
    {
        return $state->checkPermissionTo('update State');
    }

    /**
     * Determine whether the admin can delete the model.
     */
    public function delete(User $user, State $state): bool
    {
        return $state->checkPermissionTo('delete State');
    }

    /**
     * Determine whether the admin can restore the model.
     */
    public function restore(User $user, State $state): bool
    {
        return $state->checkPermissionTo('restore State');
    }

    /**
     * Determine whether the admin can permanently delete the model.
     */
    public function forceDelete(User $user, State $state): bool
    {
        return $state->checkPermissionTo('force-delete State');
    }
}
