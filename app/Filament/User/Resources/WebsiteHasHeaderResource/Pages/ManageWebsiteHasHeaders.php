<?php

namespace App\Filament\User\Resources\WebsiteHasHeaderResource\Pages;

use App\Filament\User\Resources\WebsiteHasHeaderResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageWebsiteHasHeaders extends ManageRecords
{
    protected static string $resource = WebsiteHasHeaderResource::class;

    protected static string $relationship = 'header';

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
