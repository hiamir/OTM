<?php

    namespace App\Traits;

    use App\Models\Admin;
    use App\Models\Role;
    use Carbon\Carbon;
    use Filament\Facades\Filament;
    use Illuminate\Auth\Notifications\ResetPassword;
    use Illuminate\Auth\Notifications\VerifyEmail;
    use Illuminate\Contracts\Auth\Guard;
    use Illuminate\Contracts\Auth\StatefulGuard;
    use Illuminate\Http\RedirectResponse;
    use Illuminate\Notifications\Notifiable;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Config;
    use Illuminate\Support\Facades\Redirect;
    use Illuminate\Support\Facades\Route;
    use Illuminate\Support\Facades\Session;
    use Illuminate\Support\Facades\URL;


    trait Authorize
    {
        use Notifiable;

        public string $guardName;
//        protected User|Admin $user;

//     ARRAY OF GUARDS                                                                                                //

        public static function GuardCheck($guard)
        : bool
        {
            $guardKeys = array_keys(self::Guards());
            return in_array($guard, $guardKeys);
        }

//     ARRAY OF GUARDS                                                                                                //
        public static function Guards()
        : array
        {
            return self::getGuards();
        }

//     ARRAY OF GET GUARDS                                                                                             //
        protected static function getGuards()
        : array
        {
                if((Auth::user() !==null)) {
                        if (Auth::guard('admin')->check()) {
                                $authGuards = json_decode(Auth::user()->roles()->pluck('name'), true);
                                $guards     = [];
                                if (Auth::user()->hasRole(__('auth.roles.super_admin.name'))) {
                                        $guards = array_merge(__('auth.roles.super_admin.guards'));
                                } elseif (in_array('Administrator', $authGuards)) {
                                        $guards = array_merge($guards, __('auth.roles.admin.guards'));
                                }
                                if (in_array(__('auth.roles.moderator.name'), $authGuards)) {
                                        $guards = array_merge($guards, __('auth.roles.moderator.guards'));
                                }

                                return $guards;
                        }
                }

            return [];
        }

//  CHECK IF CURRENT AUTH SUPER ADMIN  AND ADMINS EXCEPT CURRENT ADMIN                                  //
        public static function check_admin_is_current_or_super_admins($id = 'id')
        : bool
        {
            $admin = Admin::find($id);

            if (Auth::guard('admin')->user()->hasRole(__('auth.roles.super_admin.name')))
            {
                return true;
            }
            if($admin !== null){
                if ($admin->hasRole(__('auth.roles.super_admin.name')))
                {
                    return false;
                } else if (Auth::guard('admin')->user()->id === $id)
                {
                    return false;
                }
            }else{
                return false;
            }


            return true;
        }

//     ARRAY OF ADMINS                                                                                               //
        public static function admin_roles_id_name_as_array()
        {
            return Role::where('guard_name', 'admin')->whereNot('name', 'Super Admin')->get()->pluck('name', 'id');

        }

//     ARRAY OF ADMINS                                                                                               //
        public static function user_roles_id_name_as_array()
        {
            return Role::where('guard_name', 'web')->whereNot('name', 'Super User')->get()->pluck('name', 'id');

        }

//              SET FILAMENT USER                                                                                     //
        public static function setFilamentUser($guard)
        : void
        {
            if (
            Auth::guard($guard)
                ->check()
            )
            {
                Filament::auth()
                        ->setUser(
                            Auth::guard($guard)
                                ->user()
                        );
            }
        }

//      GET CONFIG AUTH GUARDS                                                                             //
        public static function installedGuards()
        : array
        {
            return array_keys(Config::get('auth.guards'));
        }

//              PUBLIC INITIATE THE GUARD                                                                             //
        public static function setGuard($guard = null)
        : StatefulGuard|null
        {

            if ($guard === null && self::getGuardName() !== null)
            {
                return self::assignGuard(self::getGuardName());
            }
            if ($guard !== null)
            {
                return self::assignGuard($guard);
            }

            return null;
        }

//      PROTECTED GET GUARD NAME FROM THE ROUTE PREFIX                                                        //

        public static function getGuardName($type = 'url')
        : string
        {
            return self::GuardName($type);
        }

//      PROTECTED GET GUARD NAME FROM THE ROUTE PREFIX                                                        //

        protected static function GuardName($type = 'url')
        : string|null
        {
            $guardName = 'web';
            switch ($type)
            {
                case 'route':
                    if (Route::getCurrentRoute() !== null)
                    {
                        $guardName = null;
                        $route     = (explode('/', Route::getCurrentRoute()->getAction()['prefix']));

                        if (in_array('admin', $route, true) || in_array('web', $route, true))
                        {
                            $guardName = 'admin';
                        } elseif (in_array('user', $route, true))
                        {
                            $guardName = 'web';
                        }
                        Session::put('guardName', $guardName);
                    }
//                    if ($guardName = null)
//                    {
//                        $guardName = self::getGuardName('url');
//                    }
                    break;

                case 'url':
                    $url = URL::current();

                    if (str_contains(strtolower($url), '/admin/'))
                    {
                        $guardName = 'admin';
                    } else if (str_contains(strtolower($url), '/user/'))
                    {
                        $guardName = 'web';
                    } elseif (str_contains(strtolower($url), 'app.filament-admins'))
                    {
                        $guardName = 'admin';
                    } elseif (str_contains(strtolower($url), 'app.filament/'))
                    {
                        $guardName = 'web';
                    } else
                    {
//                        dd(Session::get('GuardName'));
                    }
                    break;
            }

            return $guardName;
        }

//      PROTECTED SET GUARD WITH USER/ADMIN                                                                    //

        protected static function assignGuard($guard)
        : Guard|StatefulGuard|null
        {
            $guard = strtolower($guard);
            switch ($guard)
            {
                case 'admin':
                    return Auth::guard('admin');

                case 'user':
                case 'web':
                    return Auth::guard('web');
            }

            return null;
        }

//      LOGIN REDIRECT FOR USER/ADMIN GUARDS                                                                    //
        public static function loginRedirect($guardName)
        : Redirector|RedirectResponse|null
        {
//            $guardName = Authorize::getGuardName('url');
            if (($guardName === 'admin' && Auth::guard('admin')
                                               ->check()))
            {
                return Redirect::route('filament-admins.pages.dashboard');
//                return Redirect::intended(route('filament-admins.pages.dashboard'));
            }

            if (($guardName === 'web' && Auth::guard('web')
                                             ->check()))
            {
                return Redirect::route('filament.pages.dashboard');
//                return Redirect::intended(route('filament.pages.dashboard'));
            }

            return null;
        }

        //      CREATE VERIFY EMAIL URL                                                                                   //
        public static function createVerifyUrl($guardName)
        : void
        {
            VerifyEmail::createUrlUsing(
                static function ($notifiable) use ($guardName)
                {
                    $verification_verify = ($guardName === 'admin')
                        ? 'filament-admins.verification.verify'
                        : 'filament.verification.verify';

                    return URL::temporarySignedRoute(
                        $verification_verify,
                        Carbon::now()
                              ->addMinutes(Config::get('auth.verification.expire', 60)),
                        [
                            'id'   => $notifiable->getKey(),
                            'hash' => sha1($notifiable->getEmailForVerification()),
                        ]
                    );
                }
            );
        }

//      CREATE RESET PASSWORD URLS                                                                                    //
        public static function createResetPasswordUrl($resetBroker)
        : void
        {
            switch (strtolower($resetBroker))
            {
                case 'admins':
                    ResetPassword::createUrlUsing(
                        static function ($user, string $token)
                        {
                            return url(route('filament-admins.password.request') . "/$token/?email=$user->email");
                        }
                    );
                    break;

                case 'users':
                case 'default':
                    ResetPassword::createUrlUsing(
                        static function ($user, string $token)
                        {
                            return url(route('filament.password.request') . "/$token/?email=$user->email");
                        }
                    );
                    break;
            }
        }

//  RETURN GUARD OF THE USER                                                                                          //
        public static function UserGuardFromUrl()
        {
            $guard = Authorize::getGuardName('url');
            if (Auth::guard($guard)->user() !== null)
            {
                return (auth()->guard($guard)->user()->getGuarded());
            }

            return null;
        }

//  IS USER GUARD FROM URL IS ADMIN                                                                                         //
        public static function IsUserGuardFromUrlIsAdmin($user)
        : bool
        {
            return $user->getGuarded() === 'admin';
        }

//  IS USER GUARD FROM URL IS ADMIN                                                                                         //
        public static function IsUserGuardFromUrlIsWeb($user)
        : bool
        {
            return $user->getGuarded() === 'web';
        }
    }
