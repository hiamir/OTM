<?php

namespace App\Filament\Admin\Resources\CityResource\Pages;

use App\Filament\Actions\BackAction;
use App\Filament\Admin\Resources\CityResource;
use App\Traits\Breadcrumbs;
use App\Traits\Data;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Contracts\Support\Htmlable;

class ViewCity extends ViewRecord
{
    use Breadcrumbs;
    protected static string $resource = CityResource::class;

    public function getTitle(): string|Htmlable
    {
        return 'Viewing ' . $this->record->name;
    }


    protected function getHeaderActions(): array
    {
        return [
            BackAction::make('Back')->redirectUrl(name: 'Cities', url: Data::CityUrl('cities'))
        ];
    }
}
