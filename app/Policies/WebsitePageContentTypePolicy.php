<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WebsitePageContentType;
use Illuminate\Auth\Access\Response;

class WebsitePageContentTypePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('can-access WebsitePageContentType');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, WebsitePageContentType $websitePageContentType): bool
    {
        return $user->checkPermissionTo('view WebsitePageContentType');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create WebsitePageContentType');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, WebsitePageContentType $websitePageContentType): bool
    {
        return $user->checkPermissionTo('update WebsitePageContentType');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, WebsitePageContentType $websitePageContentType): bool
    {
        return $user->checkPermissionTo('delete WebsitePageContentType');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, WebsitePageContentType $websitePageContentType): bool
    {
        return $user->checkPermissionTo('restore WebsitePageContentType');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, WebsitePageContentType $websitePageContentType): bool
    {
        return $user->checkPermissionTo('force-delete WebsitePageContentType');
    }
}
