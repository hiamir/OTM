<?php

namespace App\Policies;

use App\Models\User;
use App\Traits\SpatieAccess;
use Illuminate\Auth\Access\Response;
use App\Models\Permission;
use App\Models\Admin;

class PermissionPolicy
{

        /**
         * Determine whether the admin can view any models.
         */
        public function viewAny(Admin $admin): bool
        {
                return $admin->checkPermissionTo('can-access Permission');
        }
    /**
     * Determine whether the user can view the model.
     */
    public function view(Admin $admin, Permission $permission): bool
    {
        return $admin->checkPermissionTo('view Permission');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(Admin $admin): bool
    {
        return $admin->checkPermissionTo('create Permission');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(Admin $admin, Permission $permission): bool
    {
        return $admin->checkPermissionTo('update Permission');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(Admin $admin, Permission $permission): bool
    {
        return $admin->checkPermissionTo('delete Permission');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(Admin $admin, Permission $permission): bool
    {
        return $admin->checkPermissionTo('restore Permission');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(Admin $admin, Permission $permission): bool
    {
        return $admin->checkPermissionTo('force-delete Permission');
    }
}
