<?php

namespace App\Filament\User\Resources\ManucriptProgressSchemaResource\Pages;

use App\Filament\User\Resources\ManuscriptProgressSchemaResource;
use App\Models\ManuscriptProgressSchema;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListManuscriptProgressSchemas extends ListRecords
{
    protected static string $resource = ManuscriptProgressSchemaResource::class;


    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
