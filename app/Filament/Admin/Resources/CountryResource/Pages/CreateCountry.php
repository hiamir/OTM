<?php

namespace App\Filament\Admin\Resources\CountryResource\Pages;

use App\Filament\Actions\BackAction;
use App\Filament\Admin\Resources\CountryResource;
use App\Traits\Data;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Contracts\Support\Htmlable;

class CreateCountry extends CreateRecord
{
    protected static string $resource = CountryResource::class;

    public function getTitle(): string|Htmlable
    {
        return 'New Country';
    }

    protected function getHeaderActions(): array
    {
        return [
            BackAction::make('Back')->redirectUrl(name: 'Countries', url: Data::CountryUrl('index'))
        ];
    }
}
