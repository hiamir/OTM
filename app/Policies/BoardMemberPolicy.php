<?php

namespace App\Policies;

use App\Models\BoardMember;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BoardMemberPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('can-access BoardMember');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, BoardMember $boardMember): bool
    {
        return $user->checkPermissionTo('view BoardMember');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create BoardMember');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, BoardMember $boardMember): bool
    {
        return $user->checkPermissionTo('update BoardMember');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, BoardMember $boardMember): bool
    {
        return $user->checkPermissionTo('delete BoardMember');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, BoardMember $boardMember): bool
    {
        return $user->checkPermissionTo('restore BoardMember');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, BoardMember $boardMember): bool
    {
        return $user->checkPermissionTo('force-delete BoardMember');
    }
}
