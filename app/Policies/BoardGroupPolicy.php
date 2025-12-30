<?php

namespace App\Policies;

use App\Models\BoardGroup;
use App\Models\User;

class BoardGroupPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('can-access BoardGroup');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, BoardGroup $boardGroup): bool
    {
        return $user->checkPermissionTo('view BoardGroup');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create BoardGroup');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, BoardGroup $boardGroup): bool
    {
        return $user->checkPermissionTo('update BoardGroup');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, BoardGroup $boardGroup): bool
    {
        return $user->checkPermissionTo('delete BoardGroup');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, BoardGroup $boardGroup): bool
    {
        return $user->checkPermissionTo('restore BoardGroup');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, BoardGroup $boardGroup): bool
    {
        return $user->checkPermissionTo('force-delete BoardGroup');
    }
}
