<?php

namespace App\Filament\Admin\Resources\HonorificTypeResource\Pages;

use App\Filament\Admin\Resources\HonorificTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHonorificType extends EditRecord
{
    protected static string $resource = HonorificTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
