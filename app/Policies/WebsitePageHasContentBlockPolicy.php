<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WebsitePageHasContentBlock;
use Illuminate\Auth\Access\Response;

class WebsitePageHasContentBlockPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('can-access WebsitePageHasContentBlock');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, WebsitePageHasContentBlock $websitePageHasContentBlock): bool
    {
        return $user->checkPermissionTo('view WebsitePageHasContentBlock');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create WebsitePageHasContentBlock');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, WebsitePageHasContentBlock $websitePageHasContentBlock): bool
    {
        return $user->checkPermissionTo('update WebsitePageHasContentBlock');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, WebsitePageHasContentBlock $websitePageHasContentBlock): bool
    {
        return $user->checkPermissionTo('delete WebsitePageHasContentBlock');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, WebsitePageHasContentBlock $websitePageHasContentBlock): bool
    {
        return $user->checkPermissionTo('restore WebsitePageHasContentBlock');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, WebsitePageHasContentBlock $websitePageHasContentBlock): bool
    {
        return $user->checkPermissionTo('force-delete WebsitePageHasContentBlock');
    }
}
