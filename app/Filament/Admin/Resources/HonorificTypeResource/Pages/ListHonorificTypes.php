<?php

namespace App\Filament\Admin\Resources\HonorificTypeResource\Pages;

use App\Filament\Actions\BackAction;
use App\Filament\Admin\Resources\HonorificResource;
use App\Filament\Admin\Resources\HonorificTypeResource;
use App\Traits\Data;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHonorificTypes extends ListRecords
{
    protected static string $resource = HonorificTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
            BackAction::make('Back')->redirectUrl(name: 'Honorifics', url: HonorificResource::getUrl()),
        ];
    }
}
