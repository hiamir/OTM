<?php

namespace App\Filament\User\Pages;

use App\Models\Country;
use App\Models\Honorific;
use App\Models\Invitation;
use App\Models\Tenant;
use App\Rules\PasswordRule;
use App\Traits\Eloquent;
use App\Traits\Helper;
use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Components\Component;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Http\Responses\Auth\Contracts\RegistrationResponse;
use Filament\Notifications\Notification;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Auth\SessionGuard;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Request;
use Livewire\Attributes\Url;

class Register extends \Filament\Pages\Auth\Register
{
    protected static string $view = 'filament.user.pages.register';
    #[Url]
    public $token = '';
    public $role = '';
    public ?Invitation $invitation = null;
    public ?array $data = [];
    public $user_name;
    protected string $userModel = 'App\Models\User';

    public function getHeading(): string|Htmlable
    {
        return 'Invitation Signup';
    }

    public function mount(): void
    {
        $this->user_name = '';
        $tenant = Tenant::find('omj');

        tenancy()->initialize($tenant);
        $this->invitation = Invitation::where('code', $this->token)->firstOrFail();


        if (
            !Helper::isRoleExist(Eloquent::get_role_name_from_id($this->invitation->role_id), 'web') ||
            $this->invitation->email === null) {
            abort('401');
        }
        $this->role = Eloquent::get_role_name_from_id($this->invitation->role_id);
        $this->form->fill([
            'email' => $this->invitation->email,
        ]);
    }

    /**
     * @throws \Exception
     */
    public function register(): ?RegistrationResponse
    {
        $this->validate();
        try {
            $this->rateLimit(2);
        } catch (TooManyRequestsException $exception) {
            Notification::make()
                ->title(__('filament-panels::pages/auth/register.notifications.throttled.title', [
                    'seconds' => $exception->secondsUntilAvailable,
                    'minutes' => ceil($exception->secondsUntilAvailable / 60),
                ]))
                ->body(array_key_exists('body', __('filament-panels::pages/auth/register.notifications.throttled') ?: []) ? __('filament-panels::pages/auth/register.notifications.throttled.body', [
                    'seconds' => $exception->secondsUntilAvailable,
                    'minutes' => ceil($exception->secondsUntilAvailable / 60),
                ]) : null)
                ->danger()
                ->send();

            return null;
        }
        try {
            DB::transaction(
                function () {

                    $data = $this->form->getState();
                    $data['identifier']=Helper::generateRandomNumber();
                    $user = $this->getUserModel()::create($data);
                    $user->assignRole($this->role);
                    $this->invitation->accepted = true;
                    $this->invitation->accepted_at = now();
                    $this->invitation->save();
                    app()->bind(
                        \Illuminate\Auth\Listeners\SendEmailVerificationNotification::class,
                    );

                    $this->sendEmailVerificationNotification($user);
//            event(new Registered($user));
                    Filament::auth()->login($user);

                    session()->regenerate();

                });

        } catch (\Exception $e) {
            DB::rollBack();

            Helper::errorNotification($e->getMessage());
        }

        return app(RegistrationResponse::class);
    }

    protected function getUserModel(): string
    {
//                if (isset($this->userModel)) {
//                        return $this->userModel;
//                }

        /** @var SessionGuard $authGuard */
        $currentPanel = Filament::getPanel('user');
        Filament::setCurrentPanel($currentPanel);
        $authGuard = Filament::auth();
        /** @var EloquentUserProvider $provider */
        $provider = $authGuard->getProvider();

        return $this->userModel = $provider->getModel();
    }

    /**
     * @return array<int | string, string | Form>
     */
    protected function getForms(): array
    {
	    return [
		    'form' => $this->form(
			    $this->makeForm()
				    ->schema([
					    Section::make([
						    $this->getUserNameFormComponent(),
						    $this->getEmailFormComponent(),
					    ]),
					    Section::make([
						    $this->getPasswordFormComponent(),
						    $this->getPasswordConfirmationFormComponent(),
					    ]),
					    Section::make([
						    $this->getHonorificFormComponent(),
						    $this->getFirstNameFormComponent(),
						    $this->getLastNameFormComponent(),
						    $this->getCountryFormComponent(),
					    ])


				    ])
				    ->statePath('data'),
		    ),
	    ];
    }

    public function form(Form $form): Form
    {
        return $form;
    }
//
//    protected function getEmailFormComponent(): Component
//    {
//        return TextInput::make('email')
//            ->label(__('filament-panels::pages/auth/register.form.email.label'))
//            ->email()
//            ->required()
//            ->maxLength(255)
//            ->unique($this->getUserModel());
//    }
//

    protected function getUserNameFormComponent(): Component
    {
        return
            TextInput::make('user_name')
                ->placeholder('Enter a unique user name')
                ->reactive()
                ->autocomplete("new")
                ->unique(table: 'users', column: 'user_name')
                ->alphaDash()
                ->live()
                ->afterStateUpdated(function ($livewire, $component) {
                    $livewire->validateOnly($component->getStatePath());
                })
                ->extraInputAttributes([
                    'x-data' => '{ isUserName:true}',
                    ':readOnly' => 'isUserName',
                    'x-on:click' => '(event) => { isUserName=false  }',
                ])
                ->afterStateUpdated(function ($livewire, $component) {
                    $livewire->validateOnly($component->getStatePath());
                })
                ->required()
                ->maxLength(255)
                ->autocapitalize('words')
            ->autofocus();

    }

	protected function getHonorificFormComponent(): Component
	{
		return Select::make('honorific_id')
			->Label('Honorific')
			->required()
			->options(Honorific::pluck('name', 'id'));

	}

    protected function getFirstNameFormComponent(): Component
    {
        return TextInput::make('first_name')
            ->placeholder('Enter your first name')
            ->label('First name')
         ->alpha()
            ->live()
            ->extraInputAttributes([
                'x-data' => '{ isFirstName:true}',
                ':readOnly' => 'isFirstName',
                'x-on:click' => '(event) => { isFirstName=false  }',
            ])
            ->validationMessages(['regex' => 'Name must contain only Alphabets and space'])
            ->required()
            ->maxLength(255)
            ->autofocus();
    }

    protected function getLastNameFormComponent(): Component
    {
        return TextInput::make('last_name')
            ->placeholder('Enter your last name')
            ->label('Last name')
            ->alpha()
            ->extraInputAttributes([
                'x-data' => '{ isLastName:true}',
                ':readOnly' => 'isLastName',
                'x-on:click' => '(event) => { isLastName=false  }',
            ])
            ->validationMessages(['regex' => 'Name must contain only Alphabets and space'])
            ->required()
            ->maxLength(255)
            ->autofocus();
    }



    protected function getEmailFormComponent(): Component
    {
        return Forms\Components\TextInput::make('email')
            ->placeholder('Enter your email address')
            ->label(__('filament-panels::pages/auth/register.form.email.label'))
            ->email()
            ->required()
            ->live()
            ->afterStateUpdated(function ($livewire, $component) {
                $livewire->validateOnly($component->getStatePath());
            })
            ->maxLength(255)
            ->unique($this->getUserModel())
            ->readOnly();
    }

    protected function getPasswordComponent(): Component
    {
        return TextInput::make('password')
            ->placeholder('Enter your password')
            ->label(__('filament-panels::pages/auth/register.form.password.label'))
            ->password()
            ->revealable(filament()->arePasswordsRevealable())
            ->required()
            ->extraInputAttributes([
                'x-data' => '{ isPasswordName:true}',
                ':readOnly' => 'isPasswordName',
                'x-on:click' => '(event) => { isPasswordName=false  }',
            ])
            ->rule(PasswordRule::default())
            ->dehydrateStateUsing(fn($state) => Hash::make($state))
            ->extraInputAttributes([
                'x-data' => '{ isPasswordName:true}',
                ':readOnly' => 'isPasswordName',
                'x-on:click' => '(event) => { isPasswordName=false  }',
            ])
            ->same('passwordConfirmation')
            ->validationAttribute(__('filament-panels::pages/auth/register.form.password.validation_attribute'));
    }

    protected function getPasswordConfirmationFormComponent(): Component
    {
        return TextInput::make('passwordConfirmation')
            ->placeholder('Confirm your password')
            ->label(__('filament-panels::pages/auth/register.form.password_confirmation.label'))
            ->password()
            ->extraInputAttributes([
                'x-data' => '{ isConfirmPasswordName:true}',
                ':readOnly' => 'isConfirmPasswordName',
                'x-on:click' => '(event) => { isConfirmPasswordName=false  }',
            ])
            ->revealable(filament()->arePasswordsRevealable())
            ->required()
            ->dehydrated(false);
    }

	protected function getCountryFormComponent(): Component
	{
		return Select::make('country_id')
			->reactive()
			->required()
			->label('Country')
			->options(Country::pluck('name', 'id'));
	}

    protected function getRequestRole(): string
    {
        return Crypt::decryptString(Request::get('role'));
    }
}
