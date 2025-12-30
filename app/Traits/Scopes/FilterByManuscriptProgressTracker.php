<?php

    namespace App\Traits\Scopes;

    use App\Traits\Authorize;
    use App\Traits\Data;
    use Illuminate\Database\Eloquent\Builder;
    use Illuminate\Support\Facades\Auth;

    trait FilterByManuscriptProgressTracker
    {
        public static function boot()
        {


            $guardKeys = array_keys(Authorize::Guards());
            parent::boot();
            if (Auth::guard('web')->check())
            {

                if (Auth::guard('web')->user()->hasRole(__('auth.roles.super_user.name')))
                {
                    self::addGlobalScope(function (Builder $builder)
                    {
                        $builder->select('*');
                    });
                } elseif (Auth::guard('web')->user()->hasAnyRole([__('auth.roles.editor_in_chief.name'),__('auth.roles.manager.name')]))
                {
                    self::addGlobalScope(function (Builder $builder)
                    {

                        $builder->where(function($q){
                            $q->where('manuscript_id',Data::getParameter('manuscriptID'));
                        });

                    });
                }elseif (Auth::guard('web')->user()->hasAnyRole( __('auth.roles.author.name'))){
                        self::addGlobalScope(function (Builder $builder)
                        {

                            $builder->where(function($q){
                                $q->where('manuscript_id',request('manuscriptID'));
                            })
                            ->whereHas('manuscript',function($m){
                                $m->where('user_id',Auth::user()->id);
                            });
                        });
                    }
                } else{
                    abort(403, 'Unauthorized');
                }
        }


    }