<?php

namespace App\Filament\Admin\Widgets;

use Filament\Widgets\Widget;

class PersonalInfo extends Widget
{
    protected static string $view = 'filament.admin.widgets.personal-info';

    protected int | string | array $columnSpan = 2;

}
