<?php

namespace App\Providers;

use App\Traits\Helper;
use App\Traits\Routing;
use Filament\Support\Colors\Color;
use Filament\Support\Facades\FilamentAsset;
use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentColor;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Livewire\Features\SupportFileUploads\FilePreviewController;
use Livewire\Livewire;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        FilamentColor::register([
            'primary' => Color::Blue,
            'gray' => Color::Slate
        ]);

        FilamentAsset::register([
            Css::make('my-custom-theme', __DIR__ . '/../../resources/css/app.css')->loadedOnRequest(),
        ]);

        // Only apply tenancy logic when accessing Filament panels
        $currentPath = request()->path();

        // Check if we're accessing any Filament panel
        $isAccessingPanel = str_starts_with($currentPath, 'admin') ||
            str_starts_with($currentPath, 'user') ||
            str_starts_with($currentPath, 'central');

        if ($isAccessingPanel) {
            $this->configureTenancyForPanels();
        } else {
            // Public routes (like /editorial-board, /, /articles, etc.)
            // → Do NOT abort, just initialize tenancy normally
            $this->initializeTenancySilently();
        }
    }

    /**
     * Strict tenancy setup for Filament panels only
     */
    protected function configureTenancyForPanels(): void
    {
        if (Routing::is_tenant_in_url()) {
            if (Routing::isTenant()) {
                $this->setupLivewireWithTenancy();
            } else {
                // Only abort for panel access when tenant is invalid
                abort(404, 'Tenant not found');
            }
        } else {
            // Central panel access
            if (str_starts_with(request()->path(), 'central')) {
                Livewire::setUpdateRoute(function ($handle) {
                    return Route::post('/livewire/update', $handle)
                        ->middleware(['web']);
                });
                Artisan::call('route:clear');
            } else {
                abort(403, 'Panel not authorized');
            }
        }
    }



    /**
     * Setup Livewire + Tenancy middleware for tenant panels
     */
    protected function setupLivewireWithTenancy(): void
    {
        Livewire::setUpdateRoute(function ($handle) {
            return Route::post('/livewire/update', $handle)
                ->middleware([
                    'web',
                    'universal',
                    InitializeTenancyByDomain::class,
                    PreventAccessFromCentralDomains::class,
                ]);
        });

        FilePreviewController::$middleware = ['web', 'universal', InitializeTenancyByDomain::class];

        Artisan::call('route:clear');
    }

    /**
     * Initialize tenancy for public routes without strict checks
     */
    protected function initializeTenancySilently(): void
    {
        // Only apply tenancy middleware if we're on a tenant domain
        if (Routing::is_tenant_in_url()) {
            Livewire::setUpdateRoute(function ($handle) {
                return Route::post('/livewire/update', $handle)
                    ->middleware([
                        'web',
                        'universal',
                        InitializeTenancyByDomain::class,
                        PreventAccessFromCentralDomains::class,
                    ]);
            });

            FilePreviewController::$middleware = ['web', 'universal', InitializeTenancyByDomain::class];
        }
        // No abort() here — public routes should work even if tenant detection has minor issues
    }
}
