<?php

namespace App\Traits\Scopes;

use App\Traits\Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait FilterByUser
{
    public static function boot()
    {

        parent::boot();
        if ((Auth::guard('admin')->check())){
            if (Auth::guard('admin')->user()->hasRole(__('auth.roles.super_admin.name')))
            {

                self::addGlobalScope(function (Builder $builder)
                {
                    $builder->select('*');
                });
            }
        }
        elseif ((Auth::guard('web')->check()))
        {
            if (Auth::guard('web')->user()->hasRole(__('auth.roles.super_user.name')))
            {

                self::addGlobalScope(function (Builder $builder)
                {
                    $builder->whereHas("roles");
                });
            }
            elseif (Auth::guard('web')->user()->hasRole(__('auth.roles.super_manager.name')))
            {
                self::addGlobalScope(function (Builder $builder)
                {
                    $builder->whereHas("roles");

                });
            } elseif (Auth::guard('web')->user()->hasRole(__('auth.roles.manager.name')))
            {
                self::addGlobalScope(function (Builder $builder)
                {
                    $builder->whereHas("roles");
                });
            }elseif (Auth::guard('web')->user()->hasRole(__('auth.roles.content_manager.name')))
            {
                self::addGlobalScope(function (Builder $builder)
                {
                    $builder->whereHas("roles");
                });
            }elseif (Auth::guard('web')->user()->hasRole(__('auth.roles.owner.name')))
            {

                self::addGlobalScope(function (Builder $builder)
                {
                    $builder->whereHas("roles");
                });
            }

            else
            {
                $users = Eloquent::get_current_user();

                self::addGlobalScope(function (Builder $builder) use ($users)
                {
                    $builder->whereIn('id', $users);
                });
            }

            self::retrieved(function ($model)
            {
//                    $users = Eloquent::get_all_admins_users_without_roles_admins_super_admins();
//                    self::addGlobalScope(function (Builder $builder) use ($users)
//                    {
//                        $builder->whereIn('id', $users);
//
//                    });
            });
        }else{

            if(auth()->check()){

                abort(403, 'Unauthorized');
            }
        }
    }


}
