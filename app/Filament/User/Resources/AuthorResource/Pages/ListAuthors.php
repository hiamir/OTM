<?php

namespace App\Filament\User\Resources\AuthorResource\Pages;


use App\Filament\Sharing\Resources\UserResource;
use App\Filament\Sharing\Resources\UserResource\Pages\ListUsers;
use App\Filament\User\Resources\AuthorResource;
use App\Traits\Breadcrumbs;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListAuthors extends ListRecords
{
    protected static ?string $title = 'Authors';

    protected static string $resource = AuthorResource::class;


    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),

        ];
    }

    protected function getTableQuery(): ?Builder
    {
        return static::getResource()::getEloquentQuery()->role('Author');
    }
}
