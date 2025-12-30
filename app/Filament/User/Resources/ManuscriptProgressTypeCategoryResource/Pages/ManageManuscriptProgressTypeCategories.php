<?php

namespace App\Filament\User\Resources\ManuscriptProgressTypeCategoryResource\Pages;

use App\Filament\Actions\BackAction;
use App\Filament\User\Resources\ManuscriptProgressTypeCategoryResource;
use App\Filament\User\Resources\ManuscriptProgressTypeResource;
use App\Models\ManuscriptProgressType;
use App\Traits\Data;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageManuscriptProgressTypeCategories extends ManageRecords
{
    protected static string $resource = ManuscriptProgressTypeCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->modalWidth('md'),
            BackAction::make('Back')->redirectUrl(name: 'Manuscript Progress Types', url:ManuscriptProgressTypeResource::getUrl()),
        ];
    }
}
