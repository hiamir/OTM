<?php

namespace App\Filament\User\Resources\DepartmentResource\Pages;

use App\Filament\Actions\BackAction;
use App\Filament\User\Resources\DepartmentDataResource;
use App\Filament\User\Resources\DepartmentResource;
use App\Filament\User\Resources\DepartmentTypeResource;
use App\Filament\User\Resources\OrganizationTypeResource1;
use App\Models\DepartmentData;
use App\Traits\Breadcrumbs;
use App\Traits\Data;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Colors\Color;

class ListDepartments extends ListRecords
{
        use Breadcrumbs;
    protected static string $resource = DepartmentResource::class;


        protected function getHeaderActions(): array
        {
                return [
                        Actions\CreateAction::make()->url(fn(): string => Data::DepartmentUrl('create')),

                        Action::make('DepartmentData')
                              ->color(Color::Emerald)
                              ->url(DepartmentDataResource::getUrl('department-data',['organizationID'=>Data::getParameter('organizationID')])),
                        BackAction::make('Back')->redirectUrl(name: 'Organizations', url: Data::organizationUrl('index'))

                ];
        }
}
