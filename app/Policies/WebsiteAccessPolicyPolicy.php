<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WebsiteAccessPolicy;
use Illuminate\Auth\Access\Response;

class WebsiteAccessPolicyPolicy
{
    /**
     * Determine whether the admin can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('can-access WebsiteAccessPolicy');
    }
    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, WebsiteAccessPolicy $websiteAccessPolicy): bool
    {
        return $user->checkPermissionTo('view WebsiteAccessPolicy1');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create WebsiteAccessPolicy');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, WebsiteAccessPolicy $websiteAccessPolicy): bool
    {
        return $user->checkPermissionTo('update WebsiteAccessPolicy');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, WebsiteAccessPolicy $websiteAccessPolicy): bool
    {
        return $user->checkPermissionTo('delete WebsiteAccessPolicy');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, WebsiteAccessPolicy $websiteAccessPolicy): bool
    {
        return $user->checkPermissionTo('restore WebsiteAccessPolicy');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, WebsiteAccessPolicy $websiteAccessPolicy): bool
    {
        return $user->checkPermissionTo('force-delete WebsiteAccessPolicy');
    }
}
