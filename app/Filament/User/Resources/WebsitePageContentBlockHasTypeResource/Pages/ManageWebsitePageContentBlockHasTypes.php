<?php

namespace App\Filament\User\Resources\WebsitePageContentBlockHasTypeResource\Pages;

use App\Filament\User\Resources\WebsitePageContentBlockHasTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageWebsitePageContentBlockHasTypes extends ManageRecords
{
    protected static string $resource = WebsitePageContentBlockHasTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
