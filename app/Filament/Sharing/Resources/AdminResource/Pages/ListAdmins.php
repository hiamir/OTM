<?php

namespace App\Filament\Sharing\Resources\AdminResource\Pages;

use App\Filament\Sharing\Resources\AdminResource;
use App\Filament\Sharing\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Colors\Color;
use Filament\Tables\Table;

class ListAdmins extends ListRecords
{
    protected static string $resource = AdminResource::class;



    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),

        ];
    }
}
