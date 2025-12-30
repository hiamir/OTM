<?php

namespace App\Filament\User\Resources\ManuscriptProgressTypeResource\Pages;

use App\Filament\User\Resources\ManuscriptProgressTypeCategoryGroupResource;
use App\Filament\User\Resources\ManuscriptProgressTypeCategoryResource;
use App\Filament\User\Resources\ManuscriptProgressTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;
use Filament\Support\Colors\Color;

class ManageManuscriptProgressTypes extends ManageRecords
{
    protected static string $resource = ManuscriptProgressTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->modalWidth('lg'),
            Actions\Action::make('Categories')->icon('heroicon-o-sparkles')->color('warning')->url(fn(): string => ManuscriptProgressTypeCategoryResource::getUrl()),
            Actions\Action::make('Groups')->icon('heroicon-o-rectangle-group')->color(Color::Teal)->url(fn(): string => ManuscriptProgressTypeCategoryGroupResource::getUrl())
        ];
    }
}
