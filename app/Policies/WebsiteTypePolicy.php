<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WebsiteType;
use Illuminate\Auth\Access\Response;

class WebsiteTypePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('can-access WebsiteType');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, WebsiteType $websiteType): bool
    {
        return $user->checkPermissionTo('view WebsiteType');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create WebsiteType');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, WebsiteType $websiteType): bool
    {
        return $user->checkPermissionTo('update WebsiteType');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, WebsiteType $websiteType): bool
    {
        return $user->checkPermissionTo('delete WebsiteType');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, WebsiteType $websiteType): bool
    {
        return $user->checkPermissionTo('restore WebsiteType');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, WebsiteType $websiteType): bool
    {
        return $user->checkPermissionTo('force-delete WebsiteType');
    }
}
