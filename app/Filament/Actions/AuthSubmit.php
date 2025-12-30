<?php

namespace App\Filament\Actions;


use App\Forms\Components\AuthForm;
use App\Models\Admin;
use App\Traits\Helper;
use Closure;
use Filament\Actions\Action;
use Filament\Actions\StaticAction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class AuthSubmit extends Action
{
    public array $fields = [];
    public string $formWidth = 'md';
    public string $formHeading = '';
    public string $formIcon = 'heroicon-m-queue-list';
    public string|null $formSubmitIcon = null;
    public $formDescription = '';
    public bool $isFormConfirmation = false;
    public $formSubmitLabel = 'Submit';
    protected ?Closure $modifySubmitActionUsing = null;
    protected StaticAction|bool|Closure|null $modalCancelAction = false;
    protected StaticAction|bool|Closure|null $modalSubmitAction = null;

    public function fields($fields): static
    {

        $this->fields = $fields;


        return $this;

    }

    public function submitAction(Closure|string|null $action): static
    {
        $this->modifySubmitActionUsing = $action;
        return $this;
    }

    public function run(): static
    {
//            dd(Session::get('current_password'));
//        $this->formData(['current_password'=>null]);
        parent::form([
            AuthForm::make()->fields($this, $this->fields)
        ])
            ->closeModalByClickingAway(false)
//            ->modalWidth(fn()=>(Helper::isPasswordSessionValid())? 'xl' : 'sm')
            ->modalSubmitAction(fn() => (Helper::isPasswordSessionValid()) ? null : false)
            ->modalIcon(fn() => (Helper::isPasswordSessionValid()) ? 'heroicon-o-trash' : false)
            ->after(function ($livewire) {

            })
            ->beforeFormValidated(function (Action $action, array $data, Model $record, $livewire) {
                if (!$this->isModalAuthChange($action, $livewire)) {
                    $this->authAction($data, $record);
                }
            });


        return $this;
    }

    protected function isModalAuthChange($action, $livewire): bool
    {
        if (!Helper::isPasswordSessionValid()) {

            if ($livewire !== null) {
                $livewire->dispatch('isAuthEvent', true);
            }
            $action->requiresConfirmation(fn() => true);
            $action->modalWidth('sm');
//                        $action->halt();
            return true;
        }

        if ($livewire !== null) {
            $livewire->dispatch('isAuthEvent', false);
        }
        $action->requiresConfirmation(fn() => false);
        $action->modalWidth($this->formWidth);
        return false;
    }

    /**
     * @throws \Filament\Support\Exceptions\Halt
     */
    protected function authAction(array $data, Model $record): static
    {
        $admin = Admin::find($record->id);
        if (array_key_exists('current_password', $data)) {
            if (!Hash::check($data['current_password'], $admin->password)) {
                Helper::dangerNotification('Current password did not match');
                $this->halt();
            }
        }
        return $this;
    }

    public function formSubmitLabel($formSubmitLabel): static
    {
        $this->formSubmitLabel = $formSubmitLabel;
        return $this;
    }

    public function isFormConfirmation($isFormConfirmation): static
    {
        $this->isFormConfirmation = $isFormConfirmation;
        return $this;
    }

    public function formWidth($width): static
    {
        $this->formWidth = $width;
        return $this;
    }

    public function formIcon($icon): static
    {

        $this->formIcon = $icon;
        return $this;
    }

    public function formSubmitIcon($icon): static
    {

        $this->formSubmitIcon = $icon;
        return $this;
    }

    public function formHeading($heading): static
    {

        $this->formHeading = $heading;
        return $this;
    }

    public function formDescription($description): static
    {
        $this->formDescription = $description;
        return $this;
    }

    protected function setUp(): void
    {
        parent::setUp();

    }
}
