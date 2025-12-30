<?php

namespace App\Policies;

use App\Models\Decision;
use App\Models\User;
use App\Traits\Authorize;
use App\Traits\SpatieAccess;
use Filament\Facades\Filament;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class DecisionPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param User $user
     * @return bool
     */
    public function viewAny(User $user)
    : bool
    {
        return auth()->user()->checkPermissionTo('can-access Decision');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param User $user
     * @param Decision $decision
     * @return bool
     */
    public function view(User $user, Decision $decision)
    : bool
    {
        return $user->checkPermissionTo('view Decision');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param User $user
     * @return bool
     */
    public function create(User $user)
    : bool
    {
        return $user->checkPermissionTo('create Decision');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param User $user
     * @param Decision $decision
     * @return bool
     */
    public function update(User $user, Decision $decision): bool
    {
        return $user->checkPermissionTo('update Decision');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param User $user
     * @param Decision $decision
     * @return bool
     */
    public function delete(User $user, Decision $decision)
    : bool
    {
        return $user->checkPermissionTo('delete Decision');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param User $user
     * @param Decision $decision
     * @return bool
     */
    public function restore(User $user, Decision $decision)
    : bool
    {
        return $user->checkPermissionTo('restore Decision');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param User $user
     * @param Decision $decision
     * @return bool
     */
    public function forceDelete(User $user, Decision $decision)
    : bool
    {
        return $user->checkPermissionTo('force-delete Decision');
    }
}
