<?php

namespace App\Policies;

use App\Models\City;
use App\Models\User;
use App\Traits\SpatieAccess;
use Illuminate\Auth\Access\Response;

class CityPolicy
{

    public function viewAny(City $city): bool
    {
        return $city->checkPermissionTo('can-access City');
    }

    /**
     * Determine whether the admin can view the model.
     */
    public function view(User $user, City $city): bool
    {
        return $city->checkPermissionTo('view City');
    }

    /**
     * Determine whether the admin can create models.
     */
    public function create(City $city): bool
    {
        return $city->checkPermissionTo('create City');
    }

    /**
     * Determine whether the admin can update the model.
     */
    public function update(User $user, City $city): bool
    {
        return $city->checkPermissionTo('update City');
    }

    /**
     * Determine whether the admin can delete the model.
     */
    public function delete(User $user, City $city): bool
    {
        return $city->checkPermissionTo('delete City');
    }

    /**
     * Determine whether the admin can restore the model.
     */
    public function restore(User $user, City $city): bool
    {
        return $city->checkPermissionTo('restore City');
    }

    /**
     * Determine whether the admin can permanently delete the model.
     */
    public function forceDelete(User $user, City $city): bool
    {
        return $city->checkPermissionTo('force-delete City');
    }
}
