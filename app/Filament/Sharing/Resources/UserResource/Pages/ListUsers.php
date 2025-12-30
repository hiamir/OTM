<?php

namespace App\Filament\Sharing\Resources\UserResource\Pages;

use App\Filament\Sharing\Resources\UserResource;
use App\Models\User;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Colors\Color;
use Illuminate\Database\Eloquent\Builder;
use App\Traits\Eloquent;
use Illuminate\Support\Facades\Auth;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;


    public function editAddressModal(): Action
    {
        return Action::make('fdfd')->form([])->modalHeading('dasdas')->action(fn($action)=>$action);
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    protected function getTableQuery(): ?Builder
    {
        return static::getResource()::getEloquentQuery()->whereNot('id', Auth::id());
    }
}
