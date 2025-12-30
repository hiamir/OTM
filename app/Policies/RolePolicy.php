<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\Role;
use App\Models\User;
use App\Traits\SpatieAccess;

class RolePolicy
{

    /**
     * Determine whether the admin can view any models.
     */
    public function viewAny(Admin $admin): bool
    {
        return $admin->checkPermissionTo('can-access Role','admin');
    }

    /**
     * Determine whether the admin can view the model.
     */
    public function view(Admin $admin, Role $role): bool
    {
        return $admin->checkPermissionTo('view Role');
    }

    /**
     * Determine whether the admin can create models.
     */
    public function create(Admin $admin): bool
    {
        return $admin->checkPermissionTo('create Role');
    }

    /**
     * Determine whether the admin can update the model.
     */
    public function update(Admin $admin, Role $role): bool
    {
        return $admin->checkPermissionTo('update Role');
    }

    /**
     * Determine whether the admin can delete the model.
     */
    public function delete(Admin $admin, Role $role): bool
    {
        return $admin->checkPermissionTo('delete Role');
    }

    /**
     * Determine whether the admin can restore the model.
     */
    public function restore(Admin $admin, Role $role): bool
    {
        return $admin->checkPermissionTo('restore Role');
    }

    /**
     * Determine whether the admin can permanently delete the model.
     */
    public function forceDelete(Admin $admin, Role $role): bool
    {
        return $admin->checkPermissionTo('force-delete Role');
    }
}
