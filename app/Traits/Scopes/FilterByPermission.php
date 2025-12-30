<?php

namespace App\Traits\Scopes;

use App\Traits\Authorize;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

trait FilterByPermission
{
    public static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->id = strtolower(Str::ulid()->toBase32());
        });


        if (Auth::guard('admin')->check()) {
            if (Auth::guard('admin')->user()->hasRole(__('auth.roles.super_admin.name'))) {
                self::addGlobalScope(
                    function (Builder $builder) {
                        $builder->select('*');
                    }
                );
            } elseif (Auth::guard('admin')->user()->hasRole(__('auth.roles.admin.name'))) {
                self::addGlobalScope(
                    function (Builder $builder) {
                        $builder->select('*')->where('guard_name', 'admin')->whereNot('name', __('auth.roles.super_admin.name'));
                    }
                );
            } elseif (Authorize::GuardCheck('admin')) {
                self::addGlobalScope(
                    function (Builder $builder) {
                        $builder->whereNot('name', __('auth.roles.admin.name'))->where(
                            'guard_name', 'admin'
                        )
                            ->whereNot('name', 'Super Admin');;
                    }
                );
            } else {
                self::addGlobalScope(
                    function (Builder $builder) {
                        $builder->whereNull('id');
                    }
                );
            }

        } elseif (Auth::guard('web')->check()) {
            if (Auth::guard('web')->user()->hasRole(__('auth.roles.super_user.name'))) {
                self::addGlobalScope(
                    function (Builder $builder) {
                        $builder->select('*');
                    }
                );
            } elseif (Auth::guard('web')->user()->hasRole( [ __('auth.roles.editor_in_chief.name'), __('auth.roles.manager.name')] ) ) {
                self::addGlobalScope(
                    function (Builder $builder) {
                        $builder->where('guard_name', 'web')
                            ->whereNot(
                            'name', 'Super User'
                        );
                    }
                );
            }elseif (Auth::guard('web')->user()->hasRole(__('auth.roles.owner.name'))) {

                self::addGlobalScope(
                    function (Builder $builder) {
                        $builder->where('guard_name', 'web')->where('name', 'Owner');
                    }
                );

            }

            elseif (Auth::guard('web')->user()->hasRole(__('auth.roles.author.name'))) {
                self::addGlobalScope(
                    function (Builder $builder) {
                        $builder->where('guard_name', 'web')->where('name', 'Author');
                    }
                );

            }elseif (Auth::guard('web')->user()->hasRole(__('auth.roles.content_manager.name'))) {
                self::addGlobalScope(
                    function (Builder $builder) {

                        $builder->select('*');
//                        $builder->where('guard_name', 'web')->where('name', 'Content Manager');
                    }
                );
            }
            else {
                self::addGlobalScope(
                    function (Builder $builder) {
                        $builder->whereNull('id');
                    }
                );

            }

        } else {
            abort(403, 'Unauthorized');
        }
    }

}
