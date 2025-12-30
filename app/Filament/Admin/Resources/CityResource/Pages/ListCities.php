<?php

namespace App\Filament\Admin\Resources\CityResource\Pages;

use App\Filament\Actions\BackAction;
use App\Filament\Admin\Resources\CityResource;
use App\Traits\Breadcrumbs;
use App\Traits\Data;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCities extends ListRecords
{
    use Breadcrumbs;
    protected static string $resource = CityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->url(fn(): string => Data::CityUrl('create')),
            BackAction::make('Back')->redirectUrl(name: 'States', url: Data::StateUrl('states')),
        ];
    }
}
