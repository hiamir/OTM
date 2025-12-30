<?php

namespace App\Filament\User\Resources\DepartmentResource\Pages;

use App\Filament\Actions\BackAction;
use App\Filament\User\Resources\DepartmentResource;
use App\Models\Department;
use App\Models\State;
use App\Traits\Data;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewDepartment extends ViewRecord
{
    protected static string $resource = DepartmentResource::class;

        public function getTitle(): string
        {
                return 'Viewing ' .  Department::find( $this->record->id)->name;
        }

        protected function getHeaderActions(): array
        {
                return [
                        BackAction::make('Back')->redirectUrl(name: 'Departments', url: Data::DepartmentUrl('departments'))
                ];
        }
}
