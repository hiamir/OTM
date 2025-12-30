<?php

namespace App\Filament\User\Widgets;

use Filament\Widgets\Widget;

class PersonalInfo extends Widget
{
    protected static string $view = 'filament.user.widgets.personal-info';

    protected int | string | array $columnSpan = 2;

}
