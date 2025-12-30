<?php

namespace App\Policies;

use App\Models\Journal;
use App\Models\User;
use App\Traits\Authorize;
use App\Traits\SpatieAccess;
use Filament\Facades\Filament;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class JournalPolicy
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
        return auth()->user()->checkPermissionTo('can-access Journal');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param User $user
     * @param Journal $journal
     * @return bool
     */
    public function view(User $user, Journal $journal)
    : bool
    {
        return $user->checkPermissionTo('view Journal');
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
        return $user->checkPermissionTo('create Journal');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param User $user
     * @param Journal $journal
     * @return bool
     */
    public function update(User $user, Journal $journal): bool
    {
        return $user->checkPermissionTo('update Journal');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param User $user
     * @param Journal $journal
     * @return bool
     */
    public function delete(User $user, Journal $journal)
    : bool
    {
        return $user->checkPermissionTo('delete Journal');
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param User $user
     * @param Journal $journal
     * @return bool
     */
    public function restore(User $user, Journal $journal)
    : bool
    {
        return $user->checkPermissionTo('restore Journal');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param User $user
     * @param Journal $journal
     * @return bool
     */
    public function forceDelete(User $user, Journal $journal)
    : bool
    {
        return $user->checkPermissionTo('force-delete Journal');
    }
}
