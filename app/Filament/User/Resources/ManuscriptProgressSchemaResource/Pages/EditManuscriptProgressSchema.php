<?php

namespace App\Filament\User\Resources\ManucriptProgressSchemaResource\Pages;

use App\Filament\User\Resources\ManuscriptProgressSchemaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditManuscriptProgressSchema extends EditRecord
{
    protected static string $resource = ManuscriptProgressSchemaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
