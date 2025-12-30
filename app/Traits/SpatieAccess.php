<?php

    namespace App\Traits;

    use Filament\Facades\Filament;
    use Illuminate\Routing\Route;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Request;
    use Illuminate\Support\Facades\Session;
    use Spatie\Permission\Exceptions\UnauthorizedException;
    use Spatie\Permission\Models\Role;

    trait SpatieAccess
    {
        public static function Permission($permissions)
        : bool
        {
            $filamentPanel = Filament::getPanel();
            if (($filamentPanel->getId() !== 'central') && (auth()->user()->hasRole('Super User'))) {
                return true;
            }
          if     (substr_compare('can-access',$permissions,0)===0){
              return !(auth()->user()->checkPermissionTo($permissions) == true) || true;
          }else {
              return auth()->user()->checkPermissionTo($permissions);
          }
        }

        public function permissionID($permission,$guard = null){
            $guard = Data::guard();
            $authGuard = app('auth')->guard($guard,);
            if (Auth::guard($guard)->guest()) {
                throw UnauthorizedException::notLoggedIn();
            }
            dd($permission);
        }


    }
