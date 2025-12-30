<?php

namespace App\Filament\User\Resources\ManuscriptWorkFlowTaskResource\Pages;

use App\Filament\User\Resources\ManuscriptWorkFlowTaskResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditManuscriptWorkFlowTask extends EditRecord
{
    protected static string $resource = ManuscriptWorkFlowTaskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
