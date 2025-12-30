<?php

namespace App\Providers\Filament;

use App\Filament\Admin\Resources\AdminResourceAdmin;
use App\Filament\Admin\Resources\CountryResource;
use App\Filament\Admin\Resources\HonorificResource;
use App\Filament\Admin\Resources\PermissionResource;
use App\Filament\Admin\Resources\RoleResource;
use App\Filament\Admin\Resources\TeamResource;
use App\Filament\Admin\Resources\UserResourceAdmin;
use App\Filament\Central\Pages\CentralDashboard;
use App\Filament\Central\Resources\TenantResource;
use App\Filament\Central\Resources\UserResourceCentral;
use App\Filament\Sharing\Pages\Auth\EmailVerification\EmailVerificationPrompt;
use App\Http\Middleware\ProtectedTenancy;
use App\Livewire\CustomPersonalInfo;
use Awcodes\LightSwitch\LightSwitchPlugin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationBuilder;
use Filament\Navigation\NavigationGroup;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Jeffgreco13\FilamentBreezy\BreezyCore;

class CentralPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('central')
            ->path('central')
            ->authGuard('admin')
            ->authPasswordBroker('admins')
            ->emailVerification(EmailVerificationPrompt::class)
            ->login()
            ->profile()
            ->colors([
                'primary' => Color::Fuchsia,
            ])
            ->plugins(
                [
                    LightSwitchPlugin::make()
                        ->enabledOn([
                            'auth.email',
                            'auth.login',
                            'auth.password',
                            'auth.profile',
                            'auth.register',
                        ]),

                    BreezyCore::make()
                        ->enableTwoFactorAuthentication(
                            force: false, // force the user to enable 2FA before they can use the application (default = false)
                        //                        action: CustomTwoFactorPage::class // optionally, use a custom 2FA page
                        )

                        ->myProfile(
                            shouldRegisterUserMenu: true,
                            // Sets the 'account' link in the panel User Menu (default = true)
                            shouldRegisterNavigation: false,
                            // Adds a main navigation item for the My Profile page (default = false)
                            hasAvatars: true,
                            // Enables the avatar upload form component (default = false)
                            slug: 'my-profile' // Sets the slug for the profile page (default = 'my-profile')
                        )

                        ->myProfileComponents(['personal_info'=>CustomPersonalInfo::class])
                        ->avatarUploadComponent(
                            fn($fileUpload) => $fileUpload->disableLabel()
                        )
                        ->passwordUpdateRules(
                            rules: [Password::default()->mixedCase()->symbols()->rules(['min:8'])
//                                                      ->uncompromised(3)
                        ],
                            // you may pass an array of validation rules as well. (default = ['min:8'])
                            requiresCurrentPassword: true, // when false, the user can update their password without entering their current password. (default = true)
                        ),
                ]
            )

            ->discoverResources(in: app_path('Filament/Central/Resources'), for: 'App\\Filament\\Central\\Resources')
            ->discoverPages(in: app_path('Filament/Central/Pages'), for: 'App\\Filament\\Central\\Pages')
            ->pages([
               CentralDashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Central/Widgets'), for: 'App\\Filament\\Central\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
            ])
            ->sidebarFullyCollapsibleOnDesktop()
            ->navigation(function (NavigationBuilder $builder): NavigationBuilder {
                return $builder
                    ->item(...CentralDashboard::getNavigationItems())
                    ->groups([
                        NavigationGroup::make('Users & Permissions')
                            ->icon('heroicon-s-user-group')
                            ->items([
//                                ...UserResourceCentral::getNavigationItems(),
//                                ...RoleResource::getNavigationItems(),
//                                ...PermissionResource::getNavigationItems(),
                            ]),

                        NavigationGroup::make('Tenants')
                            ->icon('heroicon-o-rectangle-stack')
                            ->items([
                                ...TenantResource::getNavigationItems(),
                            ]),

                    ]);
            })
            ->middleware([
                ProtectedTenancy::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
