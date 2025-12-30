<?php

namespace App\Policies;

use App\Traits\SpatieAccess;
use Illuminate\Auth\Access\Response;
use App\Models\Admin;
use App\Models\User;

class AdminPolicy
{


    /**
     * Determine whether the admin can view any models.
     */
    public function viewAny(Admin $admin): bool
    {
        return $admin->checkPermissionTo('can-access Admin');
    }

    /**
     * Determine whether the admin can view the model.
     */
    public function view(Admin $admin): bool
    {
        return $admin->checkPermissionTo('view Admin');
    }

    /**
     * Determine whether the admin can create models.
     */
    public function create(Admin $admin): bool
    {
        return $admin->checkPermissionTo('create Admin');
    }

    /**
     * Determine whether the admin can update the model.
     */
    public function update(Admin $admin): bool
    {
        return $admin->checkPermissionTo('update Admin');
    }

    /**
     * Determine whether the admin can delete the model.
     */
    public function delete(Admin $admin): bool
    {
        return $admin->checkPermissionTo('delete Admin');
    }

    /**
     * Determine whether the admin can restore the model.
     */
    public function restore(Admin $admin): bool
    {
        return $admin->checkPermissionTo('restore Admin');
    }

    /**
     * Determine whether the admin can permanently delete the model.
     */
    public function forceDelete(Admin $admin): bool
    {
        return $admin->checkPermissionTo('force-delete Admin');
    }
}
