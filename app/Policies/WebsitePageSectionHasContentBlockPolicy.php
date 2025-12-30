<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WebsitePageSectionHasContentBlock;
use Illuminate\Auth\Access\Response;

class WebsitePageSectionHasContentBlockPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('can-access WebsitePageSectionHasContentBlock');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, WebsitePageSectionHasContentBlock $websitePageSectionHasContent): bool
    {
        return $user->checkPermissionTo('view WebsitePageSectionHasContentBlock');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create WebsitePageSectionHasContentBlock');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, WebsitePageSectionHasContentBlock $websitePageSectionHasContent): bool
    {
        return $user->checkPermissionTo('update WebsitePageSectionHasContentBlock');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, WebsitePageSectionHasContentBlock $websitePageSectionHasContent): bool
    {
        return $user->checkPermissionTo('delete WebsitePageSectionHasContentBlock');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, WebsitePageSectionHasContentBlock $websitePageSectionHasContent): bool
    {
        return $user->checkPermissionTo('restore WebsitePageSectionHasContentBlock');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, WebsitePageSectionHasContentBlock $websitePageSectionHasContent): bool
    {
        return $user->checkPermissionTo('force-delete WebsitePageSectionHasContentBlock');
    }
}
