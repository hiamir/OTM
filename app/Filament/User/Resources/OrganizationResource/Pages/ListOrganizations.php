<?php

namespace App\Filament\User\Resources\OrganizationResource\Pages;

use App\Filament\User\Resources\DepartmentDataAloneResource;
use App\Filament\User\Resources\DepartmentDataResource;
use App\Filament\User\Resources\DepartmentTypeResource;
use App\Filament\User\Resources\OrganizationResource;
use App\Filament\User\Resources\OrganizationTypeResource;

use App\Models\Organization;
use App\Traits\Data;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Colors\Color;
use Illuminate\Support\Str;

class ListOrganizations extends ListRecords
{
    protected static string $resource = OrganizationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
            Action::make('DepartmentTypes')
                ->color(Color::Fuchsia)
                ->url(DepartmentTypeResource::getUrl()),
            Action::make('CommonDepartments')
                ->color(Color::Emerald)
                ->url(DepartmentDataAloneResource::getUrl()),
            Action::make('OrganizationTypes')
                ->color(Color::Orange)
                ->url(OrganizationTypeResource::getUrl()),

        ];
    }
}
