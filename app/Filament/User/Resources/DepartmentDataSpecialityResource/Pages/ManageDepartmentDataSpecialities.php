<?php

namespace App\Filament\User\Resources\DepartmentDataSpecialityResource\Pages;

use App\Filament\Actions\BackAction;
use App\Filament\User\Resources\DepartmentDataAloneResource;
use App\Filament\User\Resources\DepartmentDataResource;
use App\Filament\User\Resources\DepartmentDataSpecialityResource;
use App\Traits\Data;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageDepartmentDataSpecialities extends ManageRecords
{
    protected static string $resource = DepartmentDataSpecialityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->mutateFormDataUsing(function($data){
                    $data['department_data_id']=Data::getParameter('department_data_id');
                    return $data;
                })
                ->modalWidth('md'),
            BackAction::make('Back')->redirectUrl(name: 'Department data', url: DepartmentDataAloneResource::getUrl())
        ];
    }
}
