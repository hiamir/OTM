<?php

namespace App\Filament\User\Resources\ManuscriptProgressTypeCategoryGroupThemeResource\Pages;

use App\Filament\User\Resources\ManuscriptProgressTypeCategoryGroupThemeResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageManuscriptProgressTypeCategoryGroupThemes extends ManageRecords
{
    protected static string $resource = ManuscriptProgressTypeCategoryGroupThemeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
