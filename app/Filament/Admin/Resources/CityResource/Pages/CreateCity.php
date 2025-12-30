<?php

namespace App\Filament\Admin\Resources\CityResource\Pages;

use App\Filament\Actions\BackAction;
use App\Filament\Admin\Resources\CityResource;
use App\Models\State;
use App\Traits\Breadcrumbs;
use App\Traits\Data;
use Filament\Resources\Pages\CreateRecord;

class CreateCity extends CreateRecord
{
    use Breadcrumbs;

    protected static string $resource = CityResource::class;

    public function getTitle(): string
    {
        return 'New City for ' . State::find(Data::getParameter('stateID'))->name;
    }

    protected function getHeaderActions(): array
    {
        return [
            BackAction::make('Back')->redirectUrl(name: 'Cities', url: Data::CityUrl('cities'))
        ];
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['name'] = ucwords($data['name']);
        $data['country_id'] = Data::getParameter('countryID');
        $data['state_id'] = Data::getParameter('stateID');
        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return Data::CityUrl('cities');
    }
}
