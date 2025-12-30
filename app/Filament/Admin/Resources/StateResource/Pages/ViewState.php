<?php

namespace App\Filament\Admin\Resources\StateResource\Pages;

use App\Filament\Actions\BackAction;
use App\Filament\Admin\Resources\StateResource;
use App\Models\State;
use App\Traits\Breadcrumbs;
use App\Traits\Data;
use Filament\Resources\Pages\ViewRecord;

class ViewState extends ViewRecord
{
    use Breadcrumbs;
    protected static string $resource = StateResource::class;

    public function getTitle(): string
    {
        return 'Viewing ' .  State::find( $this->record->id)->name;
    }

    protected function getHeaderActions(): array
    {
        return [
            BackAction::make('Back')->redirectUrl(name: 'States', url: Data::StateUrl('states'))
        ];
    }
}
