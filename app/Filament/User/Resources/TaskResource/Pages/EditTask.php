<?php

namespace App\Filament\User\Resources\TaskResource\Pages;

use App\Filament\Actions\BackAction;
use App\Filament\User\Resources\TaskResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTask extends EditRecord
{
    protected static string $resource = TaskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            BackAction::make('Back')->redirectUrl(name: 'Tasks', url: TaskResource::getUrl()),
        ];
    }
}
