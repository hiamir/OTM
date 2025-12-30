<?php

namespace App\Filament\Admin\Resources\StateResource\Pages;

use App\Filament\Actions\BackAction;
use App\Filament\Admin\Resources\StateResource;
use App\Models\Country;
use App\Traits\Breadcrumbs;
use App\Traits\Data;
use Filament\Resources\Pages\CreateRecord;

class CreateState extends CreateRecord
{
    use Breadcrumbs;

    protected static string $resource = StateResource::class;

    public function getTitle(): string
    {
        return 'New State for ' . Country::find(Data::getParameter('countryID'))->name;
    }

    protected function getHeaderActions(): array
    {
        return [
            BackAction::make('Back')->redirectUrl(name: 'States', url: Data::StateUrl('states'))
        ];
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
       $data['name']=ucwords($data['name']);
       $data['country_id']=Data::getParameter('countryID');
       return $data;

    }

    protected function getRedirectUrl(): string
    {
        return Data::StateUrl('states');
    }
}
