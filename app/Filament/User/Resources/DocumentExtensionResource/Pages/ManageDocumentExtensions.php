<?php

namespace App\Filament\User\Resources\DocumentExtensionResource\Pages;

use App\Filament\User\Resources\DocumentExtensionResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageDocumentExtensions extends ManageRecords
{
    protected static string $resource = DocumentExtensionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->modalWidth('md')->closeModalByClickingAway(false),
        ];
    }
}
