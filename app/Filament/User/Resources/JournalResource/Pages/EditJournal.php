<?php

namespace App\Filament\User\Resources\JournalResource\Pages;

use App\Filament\User\Resources\JournalResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditJournal extends EditRecord
{
    protected static string $resource = JournalResource::class;

    protected function getActions(): array
    {
        return [
          DeleteAction::make(),
        ];
    }

}
