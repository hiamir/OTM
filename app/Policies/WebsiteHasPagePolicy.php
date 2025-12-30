<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WebsiteHasPage;
use Illuminate\Auth\Access\Response;

class WebsiteHasPagePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('can-access WebsiteHasPage');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, WebsiteHasPage $websiteHasPage): bool
    {
        return $user->checkPermissionTo('view WebsiteHasPage');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create WebsiteHasPage');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, WebsiteHasPage $websiteHasPage): bool
    {
        return $user->checkPermissionTo('update WebsiteHasPage');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, WebsiteHasPage $websiteHasPage): bool
    {
        return $user->checkPermissionTo('delete WebsiteHasPage');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, WebsiteHasPage $websiteHasPage): bool
    {
        return $user->checkPermissionTo('restore WebsiteHasPage');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, WebsiteHasPage $websiteHasPage): bool
    {
        return $user->checkPermissionTo('force-delete WebsiteHasPage');
    }
}
