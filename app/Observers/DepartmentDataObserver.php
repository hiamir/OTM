<?php

namespace App\Observers;

use App\Models\DepartmentData;
use App\Models\Department;
use App\Traits\Data;

class DepartmentDataObserver
{
    /**
     * Handle the DepartmentData "created" event.
     */
    public function created(DepartmentData $departmentData): void
    {
        // Create a new record in the departments table
        Department::create([
            'id' => \Illuminate\Support\Str::ulid(),
            'organization_id' => $departmentData->organization_id ?? Data::getParameter('organizationID'),
            'department_data_id' => $departmentData->id,
        ]);
    }

    /**
     * Handle the DepartmentData "updated" event.
     */
    public function updated(DepartmentData $departmentData): void
    {

        // Find or create the corresponding record in the departments table
        Department::updateOrCreate(
            ['department_data_id' => $departmentData->id],
            [
                'id' => \Illuminate\Support\Str::ulid(),
                'organization_id' => $departmentData->organization_id ?? Data::getParameter('organizationID'),
            ]
        );
    }

    public function deleted(DepartmentData $departmentData): void
    {
        // Delete the corresponding record in the departments table
        Department::where('department_data_id', $departmentData->id)->delete();
    }
}
