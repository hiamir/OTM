<?php

namespace App\Filament\User\Resources\DepartmentDataAloneResource\Pages;

use App\Filament\Actions\BackAction;
use App\Filament\User\Resources\DepartmentDataAloneResource;
use App\Traits\Data;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Contracts\Support\Htmlable;

class ManageDepartmentDataAlone extends ManageRecords
{
//        use Breadcrumbs;
    protected static string $resource = DepartmentDataAloneResource::class;

public function getTitle(): string|Htmlable
{
    return 'Department Data';
}

//	public function getBreadcrumbs(): array
//	{
//		$organization=Organization::find(Data::getParameter('organizationID'));
//
//		return[
//			OrganizationResource::getUrl()=>'Organizations',
//			OrganizationResource::getUrl('view',[Data::getParameter('organizationID')])=>$organization->name,
//			DepartmentResource::getUrl('departments',[Data::getParameter('organizationID')])=>'Departments',
//			DepartmentTypeResource::getUrl('department-types',[Data::getParameter('organizationID')])=>'Department Types',
//			$this->getBreadcrumb()
//		];
//	}




        protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->modalWidth('md'),
            BackAction::make('Back')->redirectUrl(name: 'Organizations', url: Data::organizationUrl('index'))
        ];
    }
}
