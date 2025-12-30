<?php

namespace App\Filament\User\Resources\DepartmentDataResource\Pages;

use App\Filament\Actions\BackAction;
use App\Filament\User\Resources\DepartmentDataResource;
use App\Filament\User\Resources\DepartmentResource;
use App\Filament\User\Resources\DepartmentTypeResource;
use App\Filament\User\Resources\OrganizationResource;
use App\Models\DepartmentData;
use App\Models\Organization;
use App\Traits\Breadcrumbs;
use App\Traits\Data;
use Filament\Actions;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Filament\Tables;

class ManageDepartmentData extends ManageRecords
{
	use Breadcrumbs;
    protected static string $resource = DepartmentDataResource::class;

	public function getBreadcrumbs(): array
	{
		$organization=Organization::find(Data::getParameter('organizationID'));

		return[
			OrganizationResource::getUrl()=>'Organizations',
			OrganizationResource::getUrl('view',[Data::getParameter('organizationID')])=>$organization->name,
			DepartmentResource::getUrl('departments',[Data::getParameter('organizationID')])=>'Departments',
			DepartmentDataResource::getUrl('department-data',[Data::getParameter('organizationID')])=>'Department Data',
			$this->getBreadcrumb()
		];
	}



    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->modalWidth('md')
                ->mutateFormDataUsing(function(array $data){
                $data['organization_id']=Data::getParameter('organizationID');
               return $data;
            })->createAnother(false),
             BackAction::make('Back')->redirectUrl(name: 'Departments', url: Data::DepartmentUrl('departments'))
        ];
    }
}
