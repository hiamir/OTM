<?php

namespace App\Providers\Filament;

use Althinect\FilamentSpatieRolesPermissions\FilamentSpatieRolesPermissionsPlugin;
use App\Filament\Admin\Pages\AdminDashboard;
use App\Filament\Admin\Resources\AdminResourceAdmin;
use App\Filament\Admin\Resources\CountryResource;
use App\Filament\Admin\Resources\DocumentExtensionResource;
use App\Filament\Admin\Resources\HeroiconResource;
use App\Filament\Admin\Resources\HonorificResource;
use App\Filament\Admin\Resources\OrganizationResource;
use App\Filament\Admin\Resources\PermissionResource;
use App\Filament\Admin\Resources\RoleResource;
use App\Filament\Admin\Resources\TeamResource;
use App\Filament\Admin\Resources\TenantResource;
use App\Filament\Admin\Resources\UserResource;
use App\Filament\Admin\Resources\UserResourceAdmin;
use App\Filament\Sharing\Pages\Auth\EmailVerification\EmailVerificationPrompt;
use App\Http\Middleware\ProtectedTenancy;
use App\Traits\Routing;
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
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->spa()
            ->id('admin')
            ->authGuard('admin')
            ->path('admin')
            ->login()
            ->emailVerification(EmailVerificationPrompt::class)
            ->passwordReset()
            ->authPasswordBroker('admins')
            ->profile()
//            ->registration()
            ->plugin(FilamentSpatieRolesPermissionsPlugin::make())
            ->colors(
                [
                    'gray' => Color::Slate,
                    'primary' => Color::Orange,
                    'danger' => Color::Rose,
                    'success' => Color::Green,
                    'warning' => Color::Violet,
                ]
            )
            ->viteTheme('resources/css/filament/admin/theme.css')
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
                        ->avatarUploadComponent(
                            fn($fileUpload) => $fileUpload->disableLabel()
                        )
                        ->passwordUpdateRules(
                            rules: [Password::default()->mixedCase()->symbols()->rules(['min:8'])
//                                ->uncompromised(3)
                        ],
                            // you may pass an array of validation rules as well. (default = ['min:8'])
                            requiresCurrentPassword: true // when false, the user can update their password without entering their current password. (default = true)
                        ),
                ]
            )
            ->discoverResources(
                in: app_path('Filament/Admin/Resources'), for: 'App\\Filament\\Admin\\Resources'
            )
            ->discoverPages(
                in: app_path('Filament/Admin/Pages'), for: 'App\\Filament\\Admin\\Pages'
            )
            ->pages(
                [
//                    Pages\Dashboard::class,
                ]
            )
            ->discoverWidgets(
                in: app_path('Filament/Admin/Widgets'), for: 'App\\Filament\\Admin\\Widgets'
            )
            ->widgets(
                [
                    Widgets\AccountWidget::class,
                    Widgets\FilamentInfoWidget::class,
                ]
            )
            ->middleware($this->middleware())
            ->authMiddleware(
                [
                    Authenticate::class,
                ]
            )
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->sidebarFullyCollapsibleOnDesktop()
            ->navigation(function (NavigationBuilder $builder): NavigationBuilder {
                return $builder
                    ->item(...AdminDashboard::getNavigationItems())
                    ->groups([

                        NavigationGroup::make('Users & Permissions')
                            ->icon('heroicon-s-user-group')
                            ->items([
                                ...AdminResourceAdmin::getNavigationItems(),
                                ...UserResourceAdmin::getNavigationItems(),
                                ...RoleResource::getNavigationItems(),
                                ...PermissionResource::getNavigationItems(),
                            ]),
                        NavigationGroup::make('Tenants & Teams')
                            ->icon('heroicon-o-rectangle-stack')
                            ->items([
                                ...TeamResource::getNavigationItems(),
                            ]),
                        NavigationGroup::make('Data')
                            ->icon('heroicon-o-rectangle-stack')
                            ->items([
                                ...CountryResource::getNavigationItems(),
                                ...HonorificResource::getNavigationItems(),
                                ...HeroiconResource::getNavigationItems()
                            ])
                    ]);
            });

//            ->navigationGroups([
//                NavigationGroup::make()
//                    ->label('Authorization')
//                    ->icon('heroicon-o-user-group'),
//                NavigationGroup::make()
//                    ->label(__(config('filament-spatie-roles-permissions.navigation_section_group')))
//                    ->icon('heroicon-o-lock-closed')
//
////                NavigationGroup::make()
////                    ->label(fn (): string => __('navigation.settings'))
////                    ->icon('heroicon-o-cog-6-tooth')
////                    ->collapsed(),
//            ])
    }

    protected function middleware(): array
    {
        $tenant = [
            InitializeTenancyByDomain::class,
            PreventAccessFromCentralDomains::class,
        ];
        $common = [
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
        ];
        return (Routing::isTenant()) ? array_merge($common, $tenant) : $common;
    }
}
