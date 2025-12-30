<?php

namespace App\Filament\Admin\Resources\HonorificResource\Pages;

use App\Filament\Admin\Resources\HonorificResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHonorific extends EditRecord
{
    protected static string $resource = HonorificResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
