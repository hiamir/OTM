<?php

namespace App\Filament\Admin\Resources\PermissionResource\Pages;

use App\Filament\Admin\Resources\PermissionResource;
use App\Models\ManuscriptProgressSchemaHasCategoryGroup;
use App\Models\ManuscriptWorkFlow;
use App\Traits\Helper;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CreatePermission extends CreateRecord
{
    protected static string $resource = PermissionResource::class;
    protected  $newRecord;
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['model_name']=ucwords($data['model_name']);
        return $data;
    }

    protected function handleRecordCreation(array $data): Model
    {
        try {
            DB::transaction(
                function () use($data){
                    $this->newRecord = parent::handleRecordCreation($data);
                    if ($this->newRecord) {
                        $this->newRecord->syncRoles($data['roles']);
                    }
                });

        } catch (\Exception $e) {
            DB::rollBack();
            Helper::errorNotification($e->getMessage());
        }
        return $this->newRecord;
    }
}
