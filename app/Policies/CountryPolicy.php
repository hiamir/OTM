<?php

namespace App\Policies;

use App\Models\Country;
use App\Models\User;
use App\Traits\SpatieAccess;
use Illuminate\Auth\Access\Response;

class CountryPolicy
{

    public function viewAny(Country $country): bool
    {
        return $country->checkPermissionTo('can-access Country');
    }

    /**
     * Determine whether the admin can view the model.
     */
    public function view(User $user, Country $country): bool
    {
        return $country->checkPermissionTo('view Country');
    }

    /**
     * Determine whether the admin can create models.
     */
    public function create(Country $country): bool
    {
        return $country->checkPermissionTo('create Country');
    }

    /**
     * Determine whether the admin can update the model.
     */
    public function update(User $user, Country $country): bool
    {
        return $country->checkPermissionTo('update Country');
    }

    /**
     * Determine whether the admin can delete the model.
     */
    public function delete(User $user, Country $country): bool
    {
        return $country->checkPermissionTo('delete Country');
    }

    /**
     * Determine whether the admin can restore the model.
     */
    public function restore(User $user, Country $country): bool
    {
        return $country->checkPermissionTo('restore Country');
    }

    /**
     * Determine whether the admin can permanently delete the model.
     */
    public function forceDelete(User $user, Country $country): bool
    {
        return $country->checkPermissionTo('force-delete Country');
    }
}
