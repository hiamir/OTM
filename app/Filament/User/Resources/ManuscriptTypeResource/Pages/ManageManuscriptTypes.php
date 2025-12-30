<?php

namespace App\Filament\User\Resources\ManuscriptTypeResource\Pages;

use App\Filament\User\Resources\ManuscriptAbstractSubHeadingTypeResource;
use App\Filament\User\Resources\ManuscriptTypeResource;
use App\Traits\Data;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\ManageRecords;
use Filament\Support\Colors\Color;

class ManageManuscriptTypes extends ManageRecords
{
    protected static string $resource = ManuscriptTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
            Action::make('Sub-Headings')
//                ->label(fn(Model $record) => 'Sub-Headings (' . count($record->abstract_sub_headings->pluck('name')
//                        ->toArray()) . ')')
//                ->button()
//                ->color(fn(Model $record) => (count($record->abstract_sub_headings->pluck('name')->toArray()) === 0)
//                    ? Color::Gray
//                    : Color::Rose)
                    ->color(Color::Teal)
                ->url(fn($record): string => ManuscriptAbstractSubHeadingTypeResource::getUrl()),
        ];
    }
}
