<?php

namespace App\Filament\User\Resources\DepartmentResource\Pages;

use App\Filament\Actions\BackAction;
use App\Filament\User\Resources\DepartmentResource;
use App\Models\Organization;
use App\Traits\Breadcrumbs;
use App\Traits\Data;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Contracts\Support\Htmlable;

class EditDepartment extends EditRecord
{
	use Breadcrumbs;
    protected static string $resource = DepartmentResource::class;

        public function getTitle(): string|Htmlable
        {
                return 'Update '.$this->record->name.' for ' . Organization::find(Data::getParameter('organizationID'))->name;
        }

        protected function getHeaderActions(): array
        {
                return [
                        Actions\DeleteAction::make(),
                        BackAction::make('Back')->redirectUrl(name: 'Departments', url: Data::departmentUrl('departments'))
                ];
        }

}
