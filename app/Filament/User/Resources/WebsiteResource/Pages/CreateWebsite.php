<?php

namespace App\Filament\User\Resources\WebsiteResource\Pages;

use App\Filament\User\Resources\WebsiteResource;
use App\Models\Website;
use AymanAlhattami\FilamentPageWithSidebar\Traits\HasPageSidebar;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateWebsite extends CreateRecord
{

    public function mount(): void
    {
       $this->record=new Website();
    }

    protected static string $resource = WebsiteResource::class;
}
