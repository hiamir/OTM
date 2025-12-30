<?php

namespace App\Policies;

use App\Models\ManuscriptProgressType;
use App\Models\User;
use App\Traits\SpatieAccess;
use Illuminate\Auth\Access\Response;

class ManuscriptProgressTypePolicy
{

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('can-access ManuscriptProgressType');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ManuscriptProgressType $manuscriptProgressType): bool
    {
        return $user->checkPermissionTo('view ManuscriptProgressType');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create ManuscriptProgressType');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ManuscriptProgressType $manuscriptProgressType): bool
    {
        return $user->checkPermissionTo('update ManuscriptProgressType');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ManuscriptProgressType $manuscriptProgressType): bool
    {
        return $user->checkPermissionTo('delete ManuscriptProgressType');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ManuscriptProgressType $manuscriptProgressType): bool
    {
        return $user->checkPermissionTo('restore ManuscriptProgressType');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ManuscriptProgressType $manuscriptProgressType): bool
    {
        return $user->checkPermissionTo('force-delete ManuscriptProgressType');
    }
}
