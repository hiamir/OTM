<?php

namespace App\Filament\User\Resources\WebsiteResource\Pages;

use App\Filament\User\Resources\WebsiteResource;
use AymanAlhattami\FilamentPageWithSidebar\Traits\HasPageSidebar;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewWebsite extends ViewRecord
{
    use HasPageSidebar;

    protected static string $resource = WebsiteResource::class;
}
