<?php

namespace App\Filament\User\Resources\DepartmentResource\Pages;

use App\Filament\Actions\BackAction;
use App\Filament\Admin\Resources\StateResource;
use App\Filament\User\Resources\DepartmentResource;
use App\Models\Country;
use App\Models\Organization;
use App\Traits\Breadcrumbs;
use App\Traits\Data;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateDepartment extends CreateRecord
{
        use Breadcrumbs;

    protected static string $resource = DepartmentResource::class;

        public function getTitle(): string
        {
                return 'New Department for ' . Organization::find(Data::getParameter('organizationID'))->name;
        }

        protected function getHeaderActions(): array
        {
                return [
                        BackAction::make('Back')->redirectUrl(name: 'Departments', url: Data::DepartmentUrl('departments'))
                ];
        }

        protected function mutateFormDataBeforeCreate(array $data): array
        {
        	$data['organization_id']=Data::getParameter('organizationID');
        	return $data;
        }

	protected function getRedirectUrl(): string
        {
	        return Data::DepartmentUrl('departments');
        }
}
