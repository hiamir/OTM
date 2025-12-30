<?php

namespace App\Filament\User\Resources\ManuscriptProgressSchemaHasCategoryGroupResource\Pages;

use App\Filament\Actions\BackAction;
use App\Filament\User\Resources\ManuscriptProgressSchemaHasCategoryGroupResource;
use App\Traits\Data;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Contracts\Support\Htmlable;

class ManageManuscriptProgressSchemaHasCategoryGroups extends ManageRecords
{
    protected static string $resource = ManuscriptProgressSchemaHasCategoryGroupResource::class;

    public function getTitle(): string|Htmlable
    {
        return 'Phases';
    }



    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('New Phase'),
            BackAction::make('Back')->redirectUrl(name: 'Manuscript Schema', url: Data::ManuscriptSchemaUrl('index'))
        ];
    }
}
