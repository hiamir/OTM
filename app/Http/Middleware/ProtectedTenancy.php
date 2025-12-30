<?php

namespace App\Http\Middleware;

use App\Traits\Routing;
use Closure;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Livewire\Features\SupportFileUploads\FilePreviewController;
use Livewire\Livewire;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomainOrSubdomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;
use Symfony\Component\HttpFoundation\Response;

class ProtectedTenancy
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Routing::is_tenant_in_url()) {

            if (Routing::isTenant()) {
                if(Filament::getCurrentPanel()->getId()==='admin' || Filament::getCurrentPanel()->getId()==='user' ) {
                    Livewire::setUpdateRoute(function ($handle) {
                        return Route::post('/livewire/update', $handle)
                            ->middleware([
                                'web',
	                            'universal',
                                InitializeTenancyByDomainOrSubdomain::class,
                                PreventAccessFromCentralDomains::class,
                            ]);
                    });
	                FilePreviewController::$middleware = ['web', 'universal', InitializeTenancyByDomain::class];
                    Artisan::call('route:clear');
                }else{
                    abort(404, 'Panel not authorized');
                }
            } else {
                abort(404, 'Tenant not found');
            }
        }else{
            if(Filament::getCurrentPanel()->getId()!=='central'){
                abort(404, 'Panel not authorized');
            }
        }

        return $next($request);
    }
}
