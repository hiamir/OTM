<?php

namespace App\Filament\Admin\Resources\HonorificResource\Pages;

use App\Filament\Actions\SubAction;
use App\Filament\Actions\SubHeaderAction;
use App\Filament\Admin\Resources\HonorificResource;
use App\Filament\Admin\Resources\HonorificTypeResource;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Colors\Color;

class ListHonorifics extends ListRecords
{
    protected static string $resource = HonorificResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
            Action::make('Honorific Types')
                ->color(Color::Emerald)
            ->url(HonorificTypeResource::getUrl())
        ];
    }
}
