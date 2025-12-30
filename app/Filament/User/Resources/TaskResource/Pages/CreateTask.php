<?php

namespace App\Filament\User\Resources\TaskResource\Pages;

use App\Filament\User\Resources\TaskResource;
use App\Models\TaskStatus;
use Filament\Actions;
use Filament\Facades\Filament;
use Filament\Resources\Pages\CreateRecord;

class CreateTask extends CreateRecord
{
    protected static string $resource = TaskResource::class;

	protected function mutateFormDataBeforeCreate(array $data): array
	{
		$status=TaskStatus::where('slug','new')->first();
		$data['user_id']=Filament::auth()->id();
		$data['created_by']=Filament::auth()->id();
		$data['updated_by']=Filament::auth()->id();
		$data['status_id']=$status->id;
		return $data;
	}

    protected function getRedirectUrl(): string
    {
      return  TaskResource::getUrl('index');
    }
}
