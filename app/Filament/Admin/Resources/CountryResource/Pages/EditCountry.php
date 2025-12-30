<?php

namespace App\Filament\Admin\Resources\CountryResource\Pages;

use App\Filament\Actions\BackAction;
use App\Filament\Admin\Resources\CountryResource;
use App\Traits\Data;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Contracts\Support\Htmlable;

class EditCountry extends EditRecord
{
    protected static string $resource = CountryResource::class;

    public function getTitle(): string|Htmlable
    {
        return 'Update ' . $this->record->name;
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            BackAction::make('Back')->redirectUrl(name: 'Countries', url: Data::CountryUrl('index')),

        ];
    }
}
