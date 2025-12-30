<?php

namespace App\Filament\Admin\Resources\PermissionResource\Pages;

use App\Filament\Admin\Resources\PermissionResource;
use App\Traits\Helper;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class EditPermission extends EditRecord
{
    public ?array $data=[];
    protected  $newRecord;
    protected static string $resource = PermissionResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['model_name']=ucwords($data['model_name']);
        $this->data=$data;
        return $data;
    }

    protected function handleRecordCreation(Model $record, array $data): Model
    {
        try {
            DB::transaction(
                function () use($record,$data){
                    $this->newRecord =  $record->update($data);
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
