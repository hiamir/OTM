<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WebsitePageSectionContentHasPoint;
use Illuminate\Auth\Access\Response;

class WebsitePageSectionContentHasPointPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('can-access WebsitePageSectionContentHasPoint');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, WebsitePageSectionContentHasPoint $websitePageSectionContentHasPoint): bool
    {
        return $user->checkPermissionTo('view WebsitePageSectionContentHasPoint');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create WebsitePageSectionContentHasPoint');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, WebsitePageSectionContentHasPoint $websitePageSectionContentHasPoint): bool
    {
        return $user->checkPermissionTo('update WebsitePageSectionContentHasPoint');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, WebsitePageSectionContentHasPoint $websitePageSectionContentHasPoint): bool
    {
        return $user->checkPermissionTo('delete WebsitePageSectionContentHasPoint');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, WebsitePageSectionContentHasPoint $websitePageSectionContentHasPoint): bool
    {
        return $user->checkPermissionTo('restore WebsitePageSectionContentHasPoint');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, WebsitePageSectionContentHasPoint $websitePageSectionContentHasPoint): bool
    {
        return $user->checkPermissionTo('force-delete WebsitePageSectionContentHasPoint');
    }
}
