<?php

namespace App\Forms\Components;

use App\Filament\Actions\AuthSubmit;
use App\Traits\Helper;
use Closure;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\Component;
use Filament\Forms\Components\Group;
use Filament\Forms\Get;
use Filament\Notifications\Notification;
use Filament\Support\Concerns\HasAlignment;
use Filament\Support\Enums\Alignment;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Component as LivewireComponent;
use Rawilk\FilamentPasswordInput\Password;

class AuthForm extends Component
{
    use HasAlignment;

    public bool $isAuth = true;
    public AuthSubmit $authSubmit;
    protected Action|null $authAction = null;
    protected string|Htmlable|null $submitAction = null;
    protected ?Closure $modifyAuthActionUsing = null;
    protected ?Closure $modifySubmitActionUsing = null;
    protected string $view = 'forms.components.auth-form';
    protected $fields;
    protected $formAction;

    protected $authIcon;
    protected $authHeading;
    protected $authDescription;


    public static function make(): static
    {
        $static = app(static::class);
        $static->configure();

        return $static;
    }

    public function authAction(?Closure $callback): static
    {
        $this->modifyAuthActionUsing = $callback;

        return $this;
    }

    public function getSubmitAction(): Action
    {

        $action = Action::make('Submit')
            ->label(__('Submit'))
            ->iconPosition('heroicon-s-key')
            ->livewireClickHandlerEnabled(false)
            ->livewireTarget('dispatchFormEvent')
            ->button();

        if ($this->modifySubmitActionUsing) {
            $action = $this->evaluate($this->modifySubmitActionUsing, [
                    'action' => $action,
                ]) ?? $action;
        }

        return $action;
    }

    public function isShowAuth(string $text): static
    {
        $this->isAuth = $text;

        return $this;
    }

    public function getIsShowAuth(): string
    {
        return $this->evaluate($this->isAuth);
    }

    public function fields($tthis, $fields): static
    {
        $this->authSubmit = $tthis;
        if ($this->checkAuth()) {
            $this->schema([
                $this->auth(),
                Group::make($fields)
            ]);
        }
        return $this;
    }


    protected function checkAuth(): bool
    {
        foreach (array_values($this->auth()->childComponents) as $value) {
            if ($value->id === 'current_password') {
                return true;
            }
        }
        return false;
    }


    public function auth(): Group
    {
        $this->authHeading = 'Sensitive Information';
        $this->authDescription = 'Verify your password to make changes';
        $this->authIcon = 'heroicon-m-lock-closed';
        return Group::make([
            Password::make('current_password')
                ->prefixIcon('heroicon-m-key')
                ->id('current_password')
//                    ->default(Session::get('current_password'))
                ->password()
                ->required()
                ->rules([
                    fn(Get $get, $record): Closure => function (string $attribute, $value, Closure $fail) use ($record) {
                        if (!Helper::isPasswordCheck($value)) {
                            $fail('Incorrect current password.');
                            Notification::make()
                                ->title('Password Incorrect!')
                                ->danger()
                                ->send();
                        }
                    }
                ])
                ->autocomplete(false)
                ->maxLength(255)
        ]);

    }


    public function getAuthAction(): Action
    {

        $action = Action::make('Authorize')
            ->label(__('Authorize'))
            ->iconPosition('heroicon-s-key')
            ->livewireClickHandlerEnabled(false)
            ->livewireTarget('dispatchFormEvent')
            ->button();

        if ($this->modifyAuthActionUsing) {
            $action = $this->evaluate($this->modifyAuthActionUsing, [
                    'action' => $action,
                ]) ?? $action;
        }

        return $action;
    }

    public function getAuthIcon(): string
    {
        return $this->authIcon;
    }

    public function getAuthHeading(): string
    {
        return $this->authHeading;
    }

    public function getAuthDescription(): string
    {
        return $this->authDescription;
    }

    public function getFormSubmitIcon(): string
    {
        return $this->authSubmit->formSubmitIcon;
    }

    public function getFormIcon(): string
    {
        return $this->authSubmit->formIcon;
    }

    public function getFormHeading(): string
    {
        return $this->authSubmit->formHeading;
    }

    public function getFormDescription(): string
    {
        return $this->authSubmit->formDescription;
    }

    protected function setUp(): void
    {

        parent::setUp();


        $this->afterStateHydrated(function (AuthForm $component): void {
            $this->isAuth = $this->isModalAuthChange();
        });

        $this->registerListeners([
            'auth' => [
                function (AuthForm $component): void {
                    /** @var LivewireComponent $livewire */
                    $livewire = $component->getLivewire();
//                    $livewire->dispatchBrowserEvent('close-modal', [ 'id' => $livewire->id() ]);

                    if (isset($this->getState()['current_password'])) {
                        Helper::addCurrentPassword($this->getState()['current_password']);
                    }
                    $this->isModalAuthChange($livewire);

                    $authFields = (array_values($component->getChildComponentContainer()->getComponents()))[0];

                    $authFields->getChildComponentContainer()->validate();

                    Helper::addPasswordSession();

                    $this->isModalAuthChange($livewire);
                }],

            'submit' => [
                function (AuthForm $component): void {

                    /** @var LivewireComponent $livewire */
                    $livewire = $component->getLivewire();
                    $this->isModalAuthChange($livewire);


                    $authFields = (array_values($component->getChildComponentContainer()->getComponents()))[1];


                    $authFields->getChildComponentContainer()->validate();


                    $admin = $authFields->getRecord();
                    $data = $authFields->getState();
                    if (array_key_exists('current_password', $data)) {

                        if (!Hash::check($authFields->getState()['current_password'], $admin->password)) {
                            Helper::dangerNotification('Current password did not match');
                        } elseif (array_key_exists('current_password', $data) && array_key_exists('password', $data)) {

                            if (strcmp($data['current_password'], $data['password']) === 0) {
                                Helper::dangerNotification('New Password cannot be same as your current password.');
                            } else {
                                try {
                                    DB::transaction(function () use ($admin, $data) {
                                        $admin->password = Hash::make($data['password']);
                                        $admin->save();
                                        Helper::successNotification('Your password was changed!');
                                    });
                                } catch (\Exception $e) {
                                    DB::rollBack();
                                    Helper::errorNotification($e);
                                }

                            }
                        }
                    }


                }]
        ]);

    }

    protected function isModalAuthChange($livewire = null): bool
    {
        if (!Helper::isPasswordSessionValid()) {
            $this->authSubmit->requiresConfirmation(fn() => true);
            $this->authSubmit->modalDescription('Authentication Required!');
            $this->authSubmit->modalIcon('heroicon-s-user');
            $this->authSubmit->modalFooterActionsAlignment(Alignment::Right);
            $this->authSubmit->modalWidth('sm');
            $this->authSubmit->modalSubmitAction(false);

            if ($livewire !== null) {
                $livewire->dispatch('isAuthEvent', true);
            }


            return true;
        }
        $this->authSubmit->requiresConfirmation($this->authSubmit->isFormConfirmation);
        $this->authSubmit->modalDescription($this->authSubmit->formDescription);
        $this->authSubmit->modalWidth($this->authSubmit->formWidth);

        if ($this->authSubmit->isFormConfirmation === true) {
            $this->authSubmit->modalIcon($this->authSubmit->formSubmitIcon);
        }

        $this->authSubmit->modalSubmitActionLabel($this->authSubmit->formSubmitLabel);
        $this->authSubmit->modalSubmitAction(null);

        if ($livewire !== null) {
            $livewire->dispatch('isAuthEvent', false);
        }
        return false;
    }
}
