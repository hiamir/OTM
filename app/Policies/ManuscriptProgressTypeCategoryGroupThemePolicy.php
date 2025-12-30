<?php

namespace App\Policies;

use App\Models\ManuscriptProgressTypeCategoryGroupTheme;
use App\Models\User;
use App\Traits\SpatieAccess;
use Illuminate\Auth\Access\Response;

class ManuscriptProgressTypeCategoryGroupThemePolicy
{
       /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('can-access ManuscriptProgressTypeCategoryGroupTheme');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ManuscriptProgressTypeCategoryGroupTheme $manuscriptProgressTypeCategoryGroupTheme): bool
    {
        return $user->checkPermissionTo('view-any ManuscriptProgressTypeCategoryGroupTheme');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('view-any ManuscriptProgressTypeCategoryGroupTheme');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ManuscriptProgressTypeCategoryGroupTheme $manuscriptProgressTypeCategoryGroupTheme): bool
    {
        return $user->checkPermissionTo('view-any ManuscriptProgressTypeCategoryGroupTheme');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ManuscriptProgressTypeCategoryGroupTheme $manuscriptProgressTypeCategoryGroupTheme): bool
    {
        return $user->checkPermissionTo('view-any ManuscriptProgressTypeCategoryGroupTheme');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ManuscriptProgressTypeCategoryGroupTheme $manuscriptProgressTypeCategoryGroupTheme): bool
    {
        return $user->checkPermissionTo('view-any ManuscriptProgressTypeCategoryGroupTheme');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ManuscriptProgressTypeCategoryGroupTheme $manuscriptProgressTypeCategoryGroupTheme): bool
    {
        return $user->checkPermissionTo('view-any ManuscriptProgressTypeCategoryGroupTheme');
    }
}
