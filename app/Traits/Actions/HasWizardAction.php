<?php

namespace App\Traits\Actions;

use App\Forms\Components\AuthWizard;
use App\Forms\Components\Wizard\Step;
use App\Traits\Helper;
use Closure;
use Filament\Actions\Action;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\HtmlString;
use Rawilk\FilamentPasswordInput\Password;

class HasWizardAction extends Action
{
//    public static Form $form;
    public static array $data;

    protected static string $formLabel = "Form";

    protected static string $currentStep = "auth";



    public static function Init(array $data): HasWizardAction
    {
        self::$data = $data;
        return HasWizardAction::make('Change Password')
            ->form([self::wizard()])
            ->modalHeading(self::$data['modalHeading'])
            ->modalCancelAction(false)
            ->modalIcon(false)
            ->modalWidth(fn() => (self::$currentStep !== 'auth') ? self::$data['formSize'] : 'sm')
            ->requiresConfirmation(fn() => self::$currentStep === 'auth')
            ->modalIcon(self::$data['modalIcon'])
            ->modalDescription(self::$data['modalDescription'])
            ->closeModalByClickingAway(false)
            ->modalSubmitAction(false);
    }


    protected static function wizard(): AuthWizard
    {
        return AuthWizard::make(self::wizardSteps())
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
            )));
    }

    protected static function wizardSteps(): array
    {
        return [self::auth_step(), self::form_step()];
    }

    protected static function auth_step(): Step
    {
        return Step::make('Auth')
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
            });
    }

    protected static function form_step(): Step
    {
        return
            Step::make('password')->id('password')
                ->formatStateUsing(fn() => self::$currentStep = (!Helper::isPasswordSessionValid() ? 'auth' : 'password'))
                ->schema([
                    Section::make(self::$data['formLabel'])
                        ->description('You should use your new password when logging in next time after changing')
                        ->icon(self::$data['formIcon'])
                        ->schema(
                            self::$data['fields']

                        )
                ]);
    }

    protected static function getFormLabel(): string
    {

        return self::$formLabel;
    }

    public static function formLabel($label)
    {
        self::$formLabel = $label;
    }


}
