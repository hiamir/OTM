<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WebsiteHasMetric;
use Illuminate\Auth\Access\Response;

class WebsiteHasMetricPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('can-access WebsiteHasMetric');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, WebsiteHasMetric $websiteHasMetric): bool
    {
        return $user->checkPermissionTo('view WebsiteHasMetric');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create WebsiteHasMetric');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, WebsiteHasMetric $websiteHasMetric): bool
    {
        return $user->checkPermissionTo('update WebsiteHasMetric');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, WebsiteHasMetric $websiteHasMetric): bool
    {
        return $user->checkPermissionTo('delete WebsiteHasMetric');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, WebsiteHasMetric $websiteHasMetric): bool
    {
        return $user->checkPermissionTo('restore WebsiteHasMetric');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, WebsiteHasMetric $websiteHasMetric): bool
    {
        return $user->checkPermissionTo('force-delete WebsiteHasMetric');
    }
}
