<?php

namespace App\Filament\User\Resources\ManuscriptResource\Pages;

use App\Filament\User\Resources\ManuscriptResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListManuscripts extends ListRecords
{
    protected static string $resource = ManuscriptResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }


}
