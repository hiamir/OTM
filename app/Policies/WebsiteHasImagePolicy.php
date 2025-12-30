<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WebsiteHasImage;
use Illuminate\Auth\Access\Response;

class WebsiteHasImagePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('can-access WebsiteLogo');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, WebsiteHasImage $websiteLogoHasLogo): bool
    {
        return $user->checkPermissionTo('view WebsiteLogo');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create WebsiteLogo');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, WebsiteHasImage $websiteLogoHasLogo): bool
    {
        return $user->checkPermissionTo('update WebsiteLogo');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, WebsiteHasImage $websiteLogoHasLogo): bool
    {
        return $user->checkPermissionTo('delete WebsiteLogo');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, WebsiteHasImage $websiteLogoHasLogo): bool
    {
        return $user->checkPermissionTo('restore WebsiteLogo');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, WebsiteHasImage $websiteLogoHasLogo): bool
    {
        return $user->checkPermissionTo('force-delete WebsiteLogo');
    }
}
