<?php

namespace App\Filament\User\Resources\ManuscriptProgressTypeLabelResource\Pages;

use App\Filament\Actions\BackAction;
use App\Filament\User\Resources\ManuscriptProgressTypeLabelResource;
use App\Filament\User\Resources\ManuscriptProgressTypeResource;
use App\Models\ManuscriptProgressType;
use App\Traits\Data;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageManuscriptProgressTypeLabels extends ManageRecords
{
    protected static string $resource = ManuscriptProgressTypeLabelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
            BackAction::make('Back')->redirectUrl(name: 'Manuscript progress types', url: ManuscriptProgressTypeResource::getUrl())
        ];
    }
}
