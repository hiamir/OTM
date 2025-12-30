<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WebsiteHasMainMenu;

class WebsiteHasMainMenuPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('can-access WebsiteHasMainMenu');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, WebsiteHasMainMenu $websiteHasMainMenu): bool
    {
        return $user->checkPermissionTo('view WebsiteHasMainMenu');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create WebsiteHasMainMenu');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, WebsiteHasMainMenu $websiteHasMainMenu): bool
    {
        return $user->checkPermissionTo('update WebsiteHasMainMenu');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, WebsiteHasMainMenu $websiteHasMainMenu): bool
    {
        return $user->checkPermissionTo('delete WebsiteHasMainMenu');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, WebsiteHasMainMenu $websiteHasMainMenu): bool
    {
        return $user->checkPermissionTo('restore WebsiteHasMainMenu');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, WebsiteHasMainMenu $websiteHasMainMenu): bool
    {
        return $user->checkPermissionTo('force-delete WebsiteHasMainMenu');
    }
}
