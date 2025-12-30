<?php

namespace App\Filament\User\Resources\ManuscriptWorkFlowResource\Pages;

use App\Filament\User\Resources\ManuscriptWorkFlowResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListManuscriptWorkFlows extends ListRecords
{
    protected static string $resource = ManuscriptWorkFlowResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
