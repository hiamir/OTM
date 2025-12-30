<?php

    namespace App\Traits\Scopes;

    use App\Models\Admin;
    use App\Traits\Eloquent;
    use App\Traits\Helper;
    use Illuminate\Database\Eloquent\Builder;
    use Illuminate\Support\Facades\Auth;

    trait FilterByAdmin
    {
        public static function boot()
        {

            parent::boot();
            if ((Auth::guard('admin')->check()))
            {
                if (Auth::guard('admin')->user()->hasRole(__('auth.roles.super_admin.name')))
                {
                    self::addGlobalScope(function (Builder $builder)
                    {
                        $builder->select('*')->with(['roles'=>fn($q)=>$q->where('guard_name','admin')])->whereNot('id',Auth::id());;
                    });
                } elseif (Auth::guard('admin')->user()->hasRole(__('auth.roles.admin.name')))
                {
                    self::addGlobalScope(function (Builder $builder)
                    {
                            $builder->role(Helper::availableRoles([__('auth.roles.admin.name'),__('auth.roles.moderator.name')],'admin'))->whereNot('id',Auth::id());

                    });
                } elseif (Auth::guard('admin')->user()->hasRole(__('auth.roles.moderator.name')))
                {
                    self::addGlobalScope(function (Builder $builder)
                    {
                        $builder->role(Helper::availableRoles([__('auth.roles.moderator.name')],'admin'))->whereNot('id',Auth::id());
                    });
                } else
                {
                    $admins = Eloquent::get_all_admins_users_without_roles_admins_super_admins();
                    self::addGlobalScope(function (Builder $builder) use ($admins)
                    {
                        $builder->whereIn('id', $admins);

                    });
                }

                self::retrieved(function ($model)
                {
//                    $admins = Eloquent::get_all_admins_users_without_roles_admins_super_admins();
//                    self::addGlobalScope(function (Builder $builder) use ($admins)
//                    {
//                        $builder->whereIn('id', $admins);
//
//                    });
                });
            }
        }


    }
