<?php

namespace App\Policies;

use App\Models\ManuscriptWorkFlow;
use App\Models\User;
use App\Traits\SpatieAccess;
use Illuminate\Auth\Access\Response;

class ManuscriptWorkFlowPolicy
{

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('can-access ManuscriptWorkFlow');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ManuscriptWorkFlow $manuscriptWorkFlow): bool
    {
        return $user->checkPermissionTo('view ManuscriptWorkFlow');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create ManuscriptWorkFlow');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ManuscriptWorkFlow $manuscriptWorkFlow): bool
    {
        return $user->checkPermissionTo('update ManuscriptWorkFlow');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ManuscriptWorkFlow $manuscriptWorkFlow): bool
    {
        return $user->checkPermissionTo('delete ManuscriptWorkFlow');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ManuscriptWorkFlow $manuscriptWorkFlow): bool
    {
        return $user->checkPermissionTo('restore ManuscriptWorkFlow');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ManuscriptWorkFlow $manuscriptWorkFlow): bool
    {
        return $user->checkPermissionTo('force-delete ManuscriptWorkFlow');
    }
}
