<?php

namespace App\Filament\User\Widgets;

use Filament\Widgets\Widget;

class InfoBox extends Widget
{
    protected static string $view = 'filament.user.widgets.info-box';

    protected int | string | array $columnSpan = 2;



}
