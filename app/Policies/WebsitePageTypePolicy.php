<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WebsitePageType;
use Illuminate\Auth\Access\Response;

class WebsitePageTypePolicy
{
    /**
     * Determine whether the admin can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('can-access WebsitePageType');
    }
    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, WebsitePageType $websitePageType): bool
    {
        return $user->checkPermissionTo('view WebsiteAccessPolicy1');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create WebsitePageType');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, WebsitePageType $websitePageType): bool
    {
        return $user->checkPermissionTo('update WebsitePageType');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, WebsitePageType $websitePageType): bool
    {
        return $user->checkPermissionTo('delete WebsitePageType');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, WebsitePageType $websitePageType): bool
    {
        return $user->checkPermissionTo('restore WebsitePageType');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, WebsitePageType $websitePageType): bool
    {
        return $user->checkPermissionTo('force-delete WebsitePageType');
    }
}
