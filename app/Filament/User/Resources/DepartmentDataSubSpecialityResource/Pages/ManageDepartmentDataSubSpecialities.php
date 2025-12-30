<?php

namespace App\Filament\User\Resources\DepartmentDataSubSpecialityResource\Pages;

use App\Filament\Actions\BackAction;
use App\Filament\User\Resources\DepartmentDataAloneResource;
use App\Filament\User\Resources\DepartmentDataSpecialityResource;
use App\Filament\User\Resources\DepartmentDataSubSpecialityResource;
use App\Traits\Data;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageDepartmentDataSubSpecialities extends ManageRecords
{
    protected static string $resource = DepartmentDataSubSpecialityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->mutateFormDataUsing(function($data){
                    $data['department_data_speciality_id']=Data::getParameter('department_data_speciality_id');
                    return $data;
                })
                ->modalWidth('md'),
            BackAction::make('Back')->redirectUrl(name: 'Department Specialities', url: DepartmentDataSpecialityResource::getUrl())
        ];
    }
}
