<?php

namespace App\Policies;

use App\Models\BoardSubGroup;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BoardSubGroupPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('can-access BoardSubGroup');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, BoardSubGroup $boardSubGroup): bool
    {
        return $user->checkPermissionTo('view BoardSubGroup');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create BoardSubGroup');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, BoardSubGroup $boardSubGroup): bool
    {
        return $user->checkPermissionTo('update BoardSubGroup');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, BoardSubGroup $boardSubGroup): bool
    {
        return $user->checkPermissionTo('delete BoardSubGroup');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, BoardSubGroup $boardSubGroup): bool
    {
        return $user->checkPermissionTo('restore BoardSubGroup');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, BoardSubGroup $boardSubGroup): bool
    {
        return $user->checkPermissionTo('forceDelete BoardSubGroup');
    }
}
