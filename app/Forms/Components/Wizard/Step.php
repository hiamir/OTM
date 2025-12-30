<?php

namespace App\Forms\Components\Wizard;

use Closure;
use Filament\Forms\Components\Component;
use Filament\Forms\Components\Contracts\CanConcealComponents;
use Illuminate\Support\Str;

class Step extends \Filament\Forms\Components\Wizard\Step
{
    protected string $view = 'forms.components.wizard.step';
}
