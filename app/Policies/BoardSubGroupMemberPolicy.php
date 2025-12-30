<?php

namespace App\Policies;

use App\Models\BoardSubGroupMember;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BoardSubGroupMemberPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('can-access BoardSubGroupMember');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, BoardSubGroupMember $boardSubGroupMember): bool
    {
        return $user->checkPermissionTo('view BoardSubGroupMember');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create BoardSubGroupMember');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, BoardSubGroupMember $boardSubGroupMember): bool
    {
        return $user->checkPermissionTo('update BoardSubGroupMember');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, BoardSubGroupMember $boardSubGroupMember): bool
    {
        return $user->checkPermissionTo('delete BoardSubGroupMember');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, BoardSubGroupMember $boardSubGroupMember): bool
    {
        return $user->checkPermissionTo('restore BoardSubGroupMember');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, BoardSubGroupMember $boardSubGroupMember): bool
    {
        return $user->checkPermissionTo('forceDelete BoardSubGroupMember');
    }
}
