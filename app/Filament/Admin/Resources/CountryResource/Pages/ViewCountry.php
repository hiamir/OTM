<?php

namespace App\Filament\Admin\Resources\CountryResource\Pages;

use App\Filament\Actions\BackAction;
use App\Filament\Admin\Resources\CountryResource;
use App\Models\Country;
use App\Traits\Breadcrumbs;
use App\Traits\Data;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Request;

class ViewCountry extends ViewRecord
{
    use Breadcrumbs;
    protected static string $resource = CountryResource::class;

    public function getTitle(): string|Htmlable
    {
        return 'Viewing ' . $this->record->name;
    }

    protected function getHeaderActions(): array
    {
        return [
            BackAction::make('Back')->redirectUrl(name: 'Countries', url: Data::CountryUrl('index'))
        ];
    }
}
