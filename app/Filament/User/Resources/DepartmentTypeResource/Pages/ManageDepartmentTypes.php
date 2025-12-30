<?php

namespace App\Filament\User\Resources\DepartmentTypeResource\Pages;

use App\Filament\Actions\BackAction;
use App\Filament\User\Resources\DepartmentDataResource;
use App\Filament\User\Resources\DepartmentResource;
use App\Filament\User\Resources\DepartmentTypeResource;
use App\Filament\User\Resources\OrganizationResource;
use App\Models\Organization;
use App\Traits\Breadcrumbs;
use App\Traits\Data;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Support\Str;

class ManageDepartmentTypes extends ManageRecords
{
//        use Breadcrumbs;
    protected static string $resource = DepartmentTypeResource::class;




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
