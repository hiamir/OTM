<?php

namespace App\Filament\User\Resources\OrganizationTypeResource\Pages;

use App\Filament\Actions\BackAction;
use App\Filament\User\Resources\OrganizationTypeResource;
use App\Traits\Data;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageOrganizationTypes extends ManageRecords
{
    protected static string $resource = OrganizationTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->modalWidth('md'),
            BackAction::make('Back')->redirectUrl(name: 'Organizations', url: Data::organizationUrl('index'))
        ];
    }
}
