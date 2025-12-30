<?php

namespace App\Filament\User\Resources\WebsiteHasMetricResource\Pages;

use App\Filament\User\Resources\WebsiteHasMetricResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageWebsiteHasMetrics extends ManageRecords
{
    protected static string $resource = WebsiteHasMetricResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
