<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WebsiteMainMenuHasSubMenu;

class WebsiteMainMenuHasSubMenuPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('can-access WebsiteMainMenuHasSubMenu');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, WebsiteMainMenuHasSubMenu $websiteMainMenuHasSubMenu): bool
    {
        return $user->checkPermissionTo('view WebsiteMainMenuHasSubMenu');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create WebsiteMainMenuHasSubMenu');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, WebsiteMainMenuHasSubMenu $websiteMainMenuHasSubMenu): bool
    {
        return $user->checkPermissionTo('update WebsiteMainMenuHasSubMenu');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, WebsiteMainMenuHasSubMenu $websiteMainMenuHasSubMenu): bool
    {
        return $user->checkPermissionTo('delete WebsiteMainMenuHasSubMenu');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, WebsiteMainMenuHasSubMenu $websiteMainMenuHasSubMenu): bool
    {
        return $user->checkPermissionTo('restore WebsiteMainMenuHasSubMenu');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, WebsiteMainMenuHasSubMenu $websiteMainMenuHasSubMenu): bool
    {
        return $user->checkPermissionTo('force-delete WebsiteMainMenuHasSubMenu');
    }
}
