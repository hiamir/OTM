<?php

namespace App\Filament\Admin\Widgets;

use Filament\Widgets\Widget;

class InfoBox extends Widget
{
    protected static string $view = 'filament.admin.widgets.info-box';

    protected int | string | array $columnSpan = 2;



}
