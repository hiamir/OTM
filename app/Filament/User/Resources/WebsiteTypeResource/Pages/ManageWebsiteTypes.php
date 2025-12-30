<?php

namespace App\Filament\User\Resources\WebsiteTypeResource\Pages;

use App\Filament\User\Resources\WebsiteTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageWebsiteTypes extends ManageRecords
{
    protected static string $resource = WebsiteTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
