<?php

namespace App\Policies;

use App\Models\ManuscriptProgressSchema;
use App\Models\User;
use App\Traits\SpatieAccess;
use Illuminate\Auth\Access\Response;

class ManuscriptProgressSchemaPolicy
{

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('can-access ManuscriptProgressSchema');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ManuscriptProgressSchema $manuscriptProgressSchema): bool
    {
        return $user->checkPermissionTo('view ManuscriptProgressSchema');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create ManuscriptProgressSchema');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ManuscriptProgressSchema $manuscriptProgressSchema): bool
    {
        return $user->checkPermissionTo('update ManuscriptProgressSchema');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ManuscriptProgressSchema $manuscriptProgressSchema): bool
    {
        return $user->checkPermissionTo('delete ManuscriptProgressSchema');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ManuscriptProgressSchema $manuscriptProgressSchema): bool
    {
        return $user->checkPermissionTo('restore ManuscriptProgressSchema');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ManuscriptProgressSchema $manuscriptProgressSchema): bool
    {
        return $user->checkPermissionTo('force-delete ManuscriptProgressSchema');
    }
}
