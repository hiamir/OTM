<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WebsitePagehasSection;
use Illuminate\Auth\Access\Response;

class WebsitePagehasSectionPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('can-access WebsitePageHasSection');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, WebsitePageHasSection $websitePageHasSection): bool
    {
        return $user->checkPermissionTo('view WebsitePageHasSection');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create WebsitePageHasSection');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, WebsitePageHasSection $websitePageHasSection): bool
    {
        return $user->checkPermissionTo('update WebsitePageHasSection');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, WebsitePageHasSection $websitePageHasSection): bool
    {
        return $user->checkPermissionTo('delete WebsitePageHasSection');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, WebsitePageHasSection $websitePageHasSection): bool
    {
        return $user->checkPermissionTo('restore WebsitePageHasSection');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, WebsitePageHasSection $websitePageHasSection): bool
    {
        return $user->checkPermissionTo('force-delete WebsitePageHasSection');
    }
}
