<?php

namespace App\Policies;

use App\Models\Manuscript;
use App\Models\User;
use App\Traits\SpatieAccess;
use Filament\Facades\Filament;
use Illuminate\Auth\Access\Response;

class ManuscriptPolicy
{

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {

        return $user->checkPermissionTo('can-access Manuscript');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Manuscript $manuscript): bool
    {
        return $user->checkPermissionTo('view Manuscript');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create Manuscript');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Manuscript $manuscript): bool
    {
        return $user->checkPermissionTo('update Manuscript');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Manuscript $manuscript): bool
    {
        return $user->checkPermissionTo('delete Manuscript');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Manuscript $manuscript): bool
    {
        return $user->checkPermissionTo('restore Manuscript');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Manuscript $manuscript): bool
    {
        return $user->checkPermissionTo('force-delete Manuscript');
    }
}
