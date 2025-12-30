<?php

namespace App\Traits\Scopes;

use App\Traits\Authorize;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

trait FilterByRole
{
    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->id = strtolower(Str::ulid()->toBase32());
        });


        if (Auth()->guard('admin')->hasUser()) {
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
                } elseif (Authorize::GuardCheck('web')) {
                    self::addGlobalScope(
                        function (Builder $builder) {
                            $builder->whereNot('name', __('auth.roles.super_user.name'))->where(
                                'guard_name', 'web'
                            );

                        }
                    );
                } else {
                    self::addGlobalScope(
                        function (Builder $builder) {
                            $builder->whereNull('id');
                        }
                    );
                }

            } elseif (Auth::guard('web')->hasUser()) {

                if (Auth::guard('web')->user()->hasRole(__('auth.roles.super_user.name'))) {
                    self::addGlobalScope(
                        function (Builder $builder) {
                            $builder->select('*')->where('guard_name', 'web');
                        }
                    );
                } elseif (Auth::guard('web')->user()->hasRole(__('auth.roles.owner.name'))) {
                    self::addGlobalScope(
                        function (Builder $builder) {
                            $builder->where('guard_name', 'web')
                                ->whereNotIn('name', ['Super User', 'Moderator', 'Super Manager']);
                        }
                    );
                } elseif (Auth::guard('web')->user()->hasRole([__('auth.roles.editor_in_chief.name')])) {
                    self::addGlobalScope(
                        function (Builder $builder) {
                            $builder->where('guard_name', 'web')
                                ->whereNotIn('name', ['Super User', 'Moderator', 'Super Manager', 'Manager']);
                        }
                    );
                }elseif (Auth::guard('web')->user()->hasRole([__('auth.roles.manuscript_check.name')])) {
                    self::addGlobalScope(
                        function (Builder $builder) {
                            $builder->where('guard_name', 'web')
                                ->whereNotIn('name', ['Super User', 'Moderator', 'Super Manager', 'Manager','owner']);
                        }
                    );
                }elseif (Auth::guard('web')->user()->hasRole([__('auth.roles.content_manager.name')])) {
                    self::addGlobalScope(
                        function (Builder $builder) {
                            $builder->where('guard_name', 'web')
                                ->whereNotIn('name', ['Super User', 'Moderator', 'Super Manager', 'Manager','owner','manuscript_checker']);
                        }
                    );
                }

                elseif (Auth::guard('web')->user()->hasRole(__('auth.roles.manager.name'))) {
                    self::addGlobalScope(
                        function (Builder $builder) {
                            $builder->where('guard_name', 'web')
                                ->whereNotIn('name', ['Super User', 'Moderator', 'Super Manager', ]);
                        }
                    );
                } elseif (Auth::guard('web')->user()->hasRole(__('auth.roles.author.name'))) {
                    self::addGlobalScope(
                        function (Builder $builder) {
                            $builder->where('guard_name', 'web')->where('name', 'Author');
                        }
                    );
                } elseif (Auth::guard('web')->user()->hasRole(__('auth.roles.content_manager.name'))) {
                self::addGlobalScope(
                    function (Builder $builder) {
                        $builder->where('guard_name', 'web')
                            ->where('name', 'Content Manager')
                        ->whereNotIn('name', ['Super User', 'Moderator', 'Super Manager', ]);

                    }
                );
            }
             else   {
                    self::addGlobalScope(
                        function (Builder $builder) {
                            $builder->where('guard_name', 'web')->where('name', 'Author');
                            $builder->whereNull('id');
                        }
                    );
                }

            } else {
                self::addGlobalScope(
                    function (Builder $builder) {
                        $builder->where('guard_name', 'web')->whereNot('name', __('auth.roles.super_user.name'));
                    });
//            abort(403, 'Unauthorized');
            }


    }
}
