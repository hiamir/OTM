<?php

namespace App\Providers\Filament;

use App\Filament\User\Pages\UserDashboard;
use App\Filament\User\Resources\BoardMemberResource;
use App\Filament\User\Resources\BoardResource;
use App\Filament\User\Resources\DecisionResource;
use App\Filament\User\Resources\DepartmentDataAloneResource;
use App\Filament\User\Resources\DepartmentDataResource;
use App\Filament\User\Resources\DocumentExtensionResource;
use App\Filament\User\Resources\DocumentTypeResource;
use App\Filament\User\Resources\ManuscriptAbstractSubHeadingTypeResource;
use App\Filament\Sharing\Pages\Auth\EmailVerification\EmailVerificationPrompt;
use App\Filament\Sharing\Pages\Auth\Login;
use App\Filament\User\Pages\UserRegistration;
use App\Filament\User\Resources\AuthorResource;
use App\Filament\User\Resources\InvitationResource;
use App\Filament\User\Resources\JournalResource;
use App\Filament\User\Resources\ManuscriptProgressSchemaResource;
use App\Filament\User\Resources\ManuscriptProgressTypeCategoryGroupThemeResource;
use App\Filament\User\Resources\ManuscriptProgressTypeResource;
use App\Filament\User\Resources\ManuscriptResource;
use App\Filament\User\Resources\ManuscriptTypeResource;
use App\Filament\User\Resources\ManuscriptWorkFlowResource;
use App\Filament\User\Resources\OrganizationResource;
use App\Filament\User\Resources\TaskResource;
use App\Filament\User\Resources\TaskStatusResource;
use App\Filament\User\Resources\TeamResource;
use App\Filament\User\Resources\UserResourceAdmin;
use App\Filament\User\Resources\HasUserResourceUser;
use App\Filament\User\Resources\WebsiteAccessPolicyResource;
use App\Filament\User\Resources\WebsiteHasHeaderResource;
use App\Filament\User\Resources\WebsitePageContentBlockHasTypeResource;
use App\Filament\User\Resources\WebsitePageContentTypeResource;
use App\Filament\User\Resources\WebsitePageTypeResource;
use App\Filament\User\Resources\WebsiteResource;
use App\Filament\User\Resources\WebsiteTypeResource;
use App\Http\Middleware\ProtectedTenancy;
use App\Livewire\CustomPersonalInfo;
use App\Models\Journal;
use App\Models\ManuscriptProgressSchema;
use App\Models\ManuscriptProgressTypeCategoryGroupTheme;
use App\Models\WebsitePageContentBlockHasType;
use App\Models\WebsitePageType;
use App\Traits\Routing;
use App\Traits\SpatieAccess;
use Awcodes\FilamentStickyHeader\StickyHeaderPlugin;
use Awcodes\LightSwitch\LightSwitchPlugin;
use Filament\Facades\Filament;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationBuilder;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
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

class UserPanelProvider extends PanelProvider
{

    use SpatieAccess;
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('user')
            ->spa()
            ->default()
            ->authGuard('web')
            ->path('user')
            ->login(Login::class)
            ->emailVerification(EmailVerificationPrompt::class)
            ->passwordReset()
            ->authPasswordBroker('users')
            ->profile()
            ->registration(UserRegistration::class)
            ->colors(
                [
                    'gray' => Color::Slate,
                    'primary' => Color::Blue,
                    'danger' => Color::Rose,
                    'success' => Color::Green,
                    'warning' => Color::Amber,
                ]
            )
            ->viteTheme('resources/css/filament/user/theme.css')
            ->plugins(
                [
//                    StickyHeaderPlugin::make(),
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
                        ->myProfileComponents(['personal_info' => CustomPersonalInfo::class])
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
            ->discoverResources(in: app_path('Filament/User/Resources'), for: 'App\\Filament\\User\\Resources')
            ->discoverPages(in: app_path('Filament/User/Pages'), for: 'App\\Filament\\User\\Pages')
            ->pages([
//                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/User/Widgets'), for: 'App\\Filament\\User\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
            ])
            ->middleware($this->middleware())
            ->authMiddleware([
                Authenticate::class,
            ])
            ->sidebarFullyCollapsibleOnDesktop()
            ->navigation(function (NavigationBuilder $builder): NavigationBuilder {
                return $builder
                    ->item(...UserDashboard::getNavigationItems())
                    ->groups([

                        NavigationGroup::make('Users & Invitations')
                            ->icon('heroicon-s-user-group')
                            ->items([
                                NavigationItem::make(HasUserResourceUser::getNavigationLabel())
                                     ->visible(SpatieAccess::Permission('can-access User'))
                                    ->url(HasUserResourceUser::getUrl()),

                                NavigationItem::make(InvitationResource::getNavigationLabel())
                                     ->visible(SpatieAccess::Permission('can-access Invitation'))
                                    ->url(InvitationResource::getUrl()),
                            ]),

                        NavigationGroup::make('Journal & Manuscripts')
                            ->icon('heroicon-s-user-group')

                            ->items([

                                NavigationItem::make(JournalResource::getNavigationLabel())
                                    ->visible(SpatieAccess::Permission('can-access Journal'))
                                    ->url(JournalResource::getUrl()),
                                NavigationItem::make(AuthorResource::getNavigationLabel())
                                    ->visible(SpatieAccess::Permission('can-access Author'))
                                    ->url(AuthorResource::getUrl()),
                                NavigationItem::make(ManuscriptResource::getNavigationLabel())
                                    ->visible(SpatieAccess::Permission('can-access Manuscript'))
                                    ->url(ManuscriptResource::getUrl()),
                                NavigationItem::make(ManuscriptTypeResource::getNavigationLabel())
                                     ->visible(SpatieAccess::Permission('can-access ManuscriptType'))
                                    ->url(ManuscriptTypeResource::getUrl()),
                                NavigationItem::make(ManuscriptProgressTypeResource::getNavigationLabel())
                                     ->visible(SpatieAccess::Permission('can-access ManuscriptProgressType'))
                                    ->url(ManuscriptProgressTypeResource::getUrl()),
                                NavigationItem::make(DecisionResource::getNavigationLabel())
                                    ->visible(SpatieAccess::Permission('can-access Decision'))
                                    ->url(DecisionResource::getUrl()),
                                NavigationItem::make(ManuscriptProgressTypeCategoryGroupThemeResource::getNavigationLabel())
                                    ->visible(SpatieAccess::Permission('can-access ManuscriptProgressTypeCategoryGroupTheme'))
                                    ->url(ManuscriptProgressTypeCategoryGroupThemeResource::getUrl()),
                                NavigationItem::make(ManuscriptProgressSchemaResource::getNavigationLabel())
                                    ->visible(SpatieAccess::Permission('can-access ManuscriptProgressSchema'))
                                    ->url(ManuscriptProgressSchemaResource::getUrl()),
                            ]),


                        NavigationGroup::make('Tasks')
                            ->icon('heroicon-s-user-group')
                            ->items([
                                NavigationItem::make(TaskStatusResource::getNavigationLabel())
                                     ->visible(SpatieAccess::Permission('can-access TaskStatus'))
                                    ->url(TaskStatusResource::getUrl()),
                                NavigationItem::make(ManuscriptWorkFlowResource::getNavigationLabel())
                                     ->visible(SpatieAccess::Permission('can-access ManuscriptWorkFlow'))
                                    ->url(ManuscriptWorkFlowResource::getUrl()),
                            ]),
                        NavigationGroup::make('Data')
                            ->icon('heroicon-o-rectangle-stack')
                            ->items([
                                NavigationItem::make(OrganizationResource::getNavigationLabel())
                                     ->visible(SpatieAccess::Permission('can-access Organization'))
                                    ->url(OrganizationResource::getUrl()),
                                NavigationItem::make(DocumentExtensionResource::getNavigationLabel())
                                     ->visible(SpatieAccess::Permission('can-access DocumentExtension'))
                                    ->url(DocumentExtensionResource::getUrl()),
                                NavigationItem::make(DocumentTypeResource::getNavigationLabel())
                                     ->visible(SpatieAccess::Permission('can-access DocumentType'))
                                    ->url(DocumentTypeResource::getUrl()),

                            ]),

                         NavigationGroup::make('Platform')
                             ->icon('heroicon-o-rectangle-stack')
                             ->items([


                                 NavigationItem::make(WebsiteResource::getNavigationLabel())
                                     ->label('Domains')
                                     ->visible(SpatieAccess::Permission('can-access Website'))
                                     ->url(WebsiteResource::getUrl()),

                                 NavigationItem::make(WebsiteTypeResource::getNavigationLabel())
                                     ->visible(SpatieAccess::Permission('can-access WebsiteType'))
                                     ->url(WebsiteTypeResource::getUrl()),

                                 NavigationItem::make(WebsiteAccessPolicyResource::getNavigationLabel())->label('Access Policies')
                                     ->visible(SpatieAccess::Permission('can-access WebsiteAccessPolicy'))
                                     ->url(WebsiteAccessPolicyResource::getUrl()),

                                 NavigationItem::make(WebsitePageTypeResource::getNavigationLabel())->label('Page types')
                                     ->visible(SpatieAccess::Permission('can-access WebsitePageType'))
                                     ->url(WebsitePageTypeResource::getUrl()),

                                 NavigationItem::make(WebsitePageContentTypeResource::getNavigationLabel())->label('Content types')
                                     ->visible(SpatieAccess::Permission('can-access WebsitePageContentType'))
                                     ->url(WebsitePageContentTypeResource::getUrl()),

                                 NavigationItem::make(BoardResource::getNavigationLabel())->label('Boards')
                                     ->visible(SpatieAccess::Permission('can-access Board'))
                                     ->url(BoardResource::getUrl()),

                             ])

                    ]);
            });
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
