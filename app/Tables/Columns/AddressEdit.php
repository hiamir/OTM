<?php

namespace App\Tables\Columns;

use Closure;
use Filament\Support\Concerns\CanBeCopied;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\Concerns\CanFormatState;
use Filament\Tables\Columns\Concerns\HasColor;
use Filament\Tables\Columns\Concerns\HasDescription;
use Filament\Tables\Columns\Concerns\HasFontFamily;
use Filament\Tables\Columns\Concerns\HasIcon;
use Filament\Tables\Columns\Concerns\HasIconColor;
use Filament\Tables\Columns\Concerns\HasWeight;

class AddressEdit extends Column
{
//    use CanBeCopied;
//    use CanFormatState;
//    use HasColor;
//    use HasDescription;
//    use HasFontFamily;
//    use HasIcon;
//    use HasIconColor;
//    use HasWeight;
    protected string $view = 'tables.columns.address-edit';

    public function submit_address()
    {
        dd('hello');
    }
}
