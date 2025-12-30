<?php

namespace App\Traits;

use App\Forms\Components\AuthWizard;
use App\Forms\Components\Wizard\Step;
use App\Models\DepartmentData;
use App\Models\Heroicon;
use App\Models\Organization;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Closure;
use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Exception;
use Filament\Actions\Action;
use Filament\Forms\Components\Section;
use Filament\Forms\Get;
use Filament\Notifications\Auth\VerifyEmail;
use Filament\Notifications\Notification;
use Filament\Support\Colors\Color;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\HtmlString;
use Livewire\Livewire;
use Rawilk\FilamentPasswordInput\Password;

trait Helper
{
    public static array $panels = ['central', 'admin', 'user'];
    protected static $currentStep = "auth";

    // FULL NAME REGEX

    public static function fullNameRegex(): string
    {
        return '/^[a-zA-Z]+(?:\s[a-zA-Z]+)+$/';
    }

//  RANDOM NUMBER GENERATOR

    public static function generateRandomNumber(): int
    {
        $number = mt_rand(100000, 999999); // better than rand()

        // call the same function if the barcode exists already
        if (self::isRandomNumberExists($number)) {
            return self::generateRandomNumber();
        }

        // otherwise, it's valid and can be used
        return $number;
    }

    public static function isRandomNumberExists($number)
    {
        // query the database and return a boolean
        // for instance, it might look like this in Laravel
        return User::where('identifier', $number)->exists();
    }


//  RANDOM PASSWORD

    public static function passwordRegex(): array
    {
        return ['regex' => '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/',
            'message' => 'Your password must contain eight characters, including one uppercase letter, one lowercase letter, one number, and one special character.'];
    }

    // PASSWORD REGEX

    public static function isPasswordCheck($password): bool
    {
        return Hash::check($password, Auth::user()->password);
    }

    //AUTHORIZE PASSWORD

    public static function addCurrentPassword($password)
    {
        session(['current_password' => $password]);
    }

    // ADD PASSWORD SESSION

    public static function invalidatePasswordSession()
    {

        session(['auth.password_confirmed_at' => 0]);
        session(['current_password' => null]);

    }

    //STORE CURRENT PASSWORD

    public static function GenerateUiAvatar($name, $bgColor = null): string
    {
//        111827
        $defaultBg = 000033;
        $bg = ($bgColor) ? $bgColor : 'random';
        return 'https://ui-avatars.com/api/?name=' . $name . '&color=FFFFFF&background=' . $bg;
    }

    // INVALIDATE PASSWORD SESSION

    public static function availableRoles(array $roles, $guard = 'web'): array
    {
        $availableRoles = [];
        foreach ($roles as $role) {
            if (Helper::isRoleExist(__('auth.roles.admin.name'), $guard)) {
                array_push($availableRoles, $role);
            }
        }
        return $availableRoles;
    }

    //      CHECK PASSWORD SESSION VALIDATED

    public static function isRoleExist($role_name, $guard_name): bool
    {
        return (count(Role::where('name', $role_name)->where('guard_name', $guard_name)->get()) > 0);
        return Count(Role::findByName($role_name, $guard_name)->get()) > 0;
    }


    //  GENERATE UI AVATAR

    /**
     * @throws Exception
     */
    public static function verifyEmailNotification($user)
    {

        try {
            Limit::perMinute(2);
        } catch (TooManyRequestsException $exception) {
            Notification::make()
                ->title(
                    __(
                        'filament-panels::pages/auth/email-verification/email-verification-prompt.notifications.notification_resend_throttled.title',
                        [
                            'seconds' => $exception->secondsUntilAvailable,
                            'minutes' => ceil(
                                $exception->secondsUntilAvailable / 60
                            ),
                        ]
                    )
                )
                ->body(
                    array_key_exists(
                        'body', __(
                        'filament-panels::pages/auth/email-verification/email-verification-prompt.notifications.notification_resend_throttled'
                    ) ?: []
                    ) ? __(
                        'filament-panels::pages/auth/email-verification/email-verification-prompt.notifications.notification_resend_throttled.body',
                        [
                            'seconds' => $exception->secondsUntilAvailable,
                            'minutes' => ceil(
                                $exception->secondsUntilAvailable / 60
                            ),
                        ]
                    ) : null
                )
                ->danger()
                ->send();

            return;
        }
        if (!method_exists($user, 'notify')) {
            $userClass = $user::class;
            throw new Exception("Model [{$userClass}] does not have a [notify()] method.");
        }
        ($user->getTable() === 'admins')
            ? Helper::createVerifyUrl('admin')
            : Helper::createVerifyUrl('web');
        $user->sendEmailVerificationNotification();

        Notification::make()
            ->title("A email has been sent to " . $user->email . " to verify email address")
            ->success()
            ->send();
    }

    // CHECK IF ROLE EXISTS

    public static function createVerifyUrl($guardName)

    {
        VerifyEmail::createUrlUsing(
            static function ($notifiable) use ($guardName) {
                $verification_verify = ($guardName === 'admin')
                    ? 'filament.admin.auth.email-verification.verify'
                    : 'filament.user.auth.email-verification.verify';

                return URL::temporarySignedRoute(
                    $verification_verify,
                    Carbon::now()
                        ->addMinutes(Config::get('auth.verification.expire', 60)),
                    [
                        'id' => $notifiable->getKey(),
                        'hash' => sha1($notifiable->getEmailForVerification()),
                    ]
                );
            }
        );
    }

    public static function successNotification($title, $body = null)
    {
        ($body === null) ?
            Notification::make()
                ->title($title)
                ->success()
                ->send() :
            Notification::make()
                ->title($title)
                ->body($body)
                ->success()
                ->send();
    }


    // AVAILABLE ROLES

    public static function warningNotification($title, $body = null)
    {
        ($body === null) ?
            Notification::make()
                ->title($title)
                ->warning()
                ->send() :
            Notification::make()
                ->title($title)
                ->body($body)
                ->warning()
                ->send();
    }

    //NOTIFICATION DANGER

    public static function errorNotification($msg)
    {
        if (!Config::get('app.detail_errors')) {
            $msg = "Error creating record, Please contact administrator";
        }
        Notification::make()
            ->title($msg)
            ->danger()
            ->persistent()
            ->send();
    }

    // GENERATE LINK CODE

    public static function dangerNotification($msg)
    {

        Notification::make()
            ->title($msg)
            ->danger()
            ->send();
    }

    public static function linkCode($email): string
    {

        return substr(md5(rand(0, 9) . $email . time()), 0, 32);
    }

    public static function AuthWizardAction(): Action
    {
        return Action::make('Change Password')
            ->form([
                AuthWizard::make([
                    Step::make('Auth')
                        ->formatStateUsing(fn() => self::$currentStep = 'auth')
                        ->schema([
                            Section::make('Sensitive Information')
                                ->description('Please verify your password in order to make changes')
                                ->icon('heroicon-s-key')
                                ->schema([
                                    Password::make('current_password')
                                        ->password()
                                        ->required()
                                        ->rules([
                                            fn(Get $get, $record): Closure => function (string $attribute, $value, Closure $fail) use ($record) {

                                                if (!Hash::check($value, $record->password)) {
                                                    $fail('Incorrect current password.');
                                                    Notification::make()
                                                        ->title('Password Incorrect!')
                                                        ->danger()
                                                        ->send();
                                                }
                                            }
                                        ])
                                        ->dehydrateStateUsing(fn(string $state): string => Hash::make($state))
                                        ->dehydrated(fn(?string $state): bool => filled($state))
                                        //                        ->required(fn(string $operation): bool => $operation === 'create')
                                        ->autocomplete(false)
                                        ->maxLength(255),
                                ])->iconColor('primary'),
                        ])
                        ->hidden(Helper::isPasswordSessionValid())
                        ->beforeValidation(function () {

                        })
                        ->afterValidation(function () {
                            self::$currentStep = 'password';
                            Helper::addPasswordSession();
                        }),
                    Step::make('password')->id('password')
                        ->formatStateUsing(fn() => self::$currentStep = (!Helper::isPasswordSessionValid() ? 'auth' : 'password'))
                        ->schema([

                            Section::make('New Password')
                                ->description('You should use your new password when logging in next time after changing')
                                ->icon('heroicon-s-key')
                                ->schema([
                                    Password::make('password')
                                        ->copyable()
                                        ->copyIconColor(Color::Slate)
                                        ->reGeneratePassword()
                                        ->generatePasswordUsing(fn() => Helper::random_password())
//                        ->regeneratePasswordIcon('heroicon-m-arrow-path')
                                        ->regeneratePasswordIconColor('success')
                                        ->regeneratePasswordTooltip('Generate new password')
                                        ->notifyOnPasswordRegenerate(false)
                                        ->password()
                                        ->required()
                                        ->confirmed()
                                        ->dehydrateStateUsing(fn(string $state): string => Hash::make($state))
                                        ->dehydrated(fn(?string $state): bool => filled($state))
//                        ->required(fn(string $operation): bool => $operation === 'create')
                                        ->autocomplete(false)
                                        ->maxLength(255),
                                    Password::make('password_confirmation')
                                        ->password()
                                        ->required()
                                        ->dehydrateStateUsing(fn(string $state): string => Hash::make($state))
                                        ->dehydrated(fn(?string $state): bool => filled($state))
                                        ->required(fn(string $operation): bool => $operation === 'create')
                                        ->autocomplete(false)
                                        ->maxLength(255),

                                ])
                        ]),

                ])
                    ->nextAction(fn($action) => $action->label('Authorize'))
                    ->previousAction(fn($action) => $action->label('Back'))
                    ->submitAction(new HtmlString(Blade::render(<<<BLADE
                            <x-filament::button
                                type="submit"
                                size="sm"
                            >
                                Submit
                            </x-filament::button>
                        BLADE
                    )))
            ])
            ->modalCancelAction(false)
            ->modalIcon(false)
            ->modalWidth(fn() => (self::$currentStep !== 'auth') ? 'xl' : 'sm')
            ->requiresConfirmation(fn() => self::$currentStep === 'auth')
            ->modalHeading('Change Password')
            ->modalIcon('heroicon-s-user')
            ->modalDescription('Administrator')
            ->closeModalByClickingAway(false)
            ->modalSubmitAction(false);
    }

    public static function isPasswordSessionValid(): bool
    {

        return (session()->has('auth.password_confirmed_at') && (time() - session(
                    'auth.password_confirmed_at', 0
                )) < config('filament-breezy.password_timeout'));
    }


    // WIZARD AUTH FORM

    public static function addPasswordSession()
    {
        if (!self::isPasswordSessionValid()) {
            session(['auth.password_confirmed_at' => time()]);
        }
    }

//    CHECK IF PANEL EXISTS IN URL

    public static function random_password(): string
    {
        $random_characters = 2;
        $lower_case = "abcdefghijklmnopqrstuvwxyz";
        $upper_case = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
        $numbers = "1234567890";
        $symbols = "!@#$%^&*";
        $lower_case = str_shuffle($lower_case);
        $upper_case = str_shuffle($upper_case);
        $numbers = str_shuffle($numbers);
        $symbols = str_shuffle($symbols);
        $random_password = substr($lower_case, 0, $random_characters);
        $random_password .= substr($upper_case, 0, $random_characters);
        $random_password .= substr($numbers, 0, $random_characters);
        $random_password .= substr($symbols, 0, $random_characters);

        return str_shuffle($random_password);
    }

    public static function url_panel_exits(): bool
    {
        $panel = (self::url_panel());
        return $panel !== null;

    }

    // CREATE VERIFY USER EMAIL URL

    public static function url_panel()
    {
        $url = parse_url(Livewire::originalUrl());
        if (array_key_exists('path', $url)) {
            $path = explode("/", stripslashes($url['path']));
//            dd(!in_array(strtolower($path[1]), self::$panels));
//            if (!in_array(strtolower($path[1]), self::$panels)) {
//                abort(404);
//            }
            return strtolower($path[1]);
        }
        return null;
    }

    //DELETE DIRECTORY

    public static function deleteDirectory(string $dir): bool
    {

        if (!file_exists($dir)) {
            return true;
        }

        if (!is_dir($dir)) {
            return unlink($dir);
        }

        foreach (scandir($dir) as $item) {
            if ($item == '.' || $item == '..') {
                continue;
            }

            if (!self::deleteDirectory($dir . DIRECTORY_SEPARATOR . $item)) {
                return false;
            }

        }

        return rmdir($dir);
    }

//  HEROICONS SELECT OPTIONS

    public static function heroicons($isSolid = true)
    {
        $options = [];
        $layout = (is_bool($isSolid)) ? $isSolid : true;
        $layout = ($isSolid) ? 'icon_solid' : 'icon_outline';
        foreach (Heroicon::all()->pluck($layout, 'id') as $key => $value) {

            $options[$key] = '<div class="flex flex-row justify-start items-center"><span  class="flex items-center w-6 h-6 text-gray-500">' . svg($value)->toHtml() . '</span> <span class="ml-2">' . $value . '</span ></div>';
        }
        return $options;
    }

//  GET ADDRESS

    public static function getAddressWithDepartment($organizationID, $departmentID): string
    {
        $department = DepartmentData::find($departmentID);
       return ($department->prefix!==null) ? $department->prefix.' '. $department->name . ', ' . self::getAddress($organizationID):$department->name . ', ' . self::getAddress($organizationID);
    }

//  GET ADDRESS

    public static function getAddress($id): string
    {
        $organization = Organization::find($id);
        if ($organization) {
            $organizationWithAddress = $organization->name;

            if ($organization->city_id !== null) {
                $organizationWithAddress = $organizationWithAddress . ', ' . Eloquent::get_city_name($organization->city_id);
            }
            if ($organization->state_id !== null) {
                $organizationWithAddress = $organizationWithAddress . ', ' . Eloquent::get_state_name($organization->state_id);
            }
            if ($organization->country_id !== null) {
                $organizationWithAddress = $organizationWithAddress . ', ' . Eloquent::get_country_name($organization->country_id);
            }
            return $organizationWithAddress;
        }
        return '';
    }


    //FILTER ONLY LETTER AND SPACES
    public static function filterOnlyLetterAndSpaces($state): array|string|null
    {
        return preg_replace('/[^A-Za-z.\-_]\s/', '', $state);
    }

    //FILTER ONLY LETTER
    public static function filterOnlyLetter($state): array|string|null
    {
        return preg_replace('/[^A-Za-z.\-_]\s/', '', $state);
    }
}
