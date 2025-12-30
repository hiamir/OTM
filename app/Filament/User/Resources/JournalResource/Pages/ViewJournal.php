<?php

namespace App\Filament\User\Resources\JournalResource\Pages;

use App\Filament\User\Resources\JournalResource;
use App\Models\User;
use Filament\Actions;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextEntrySize;

class ViewJournal extends ViewRecord
{
    protected static string $resource = JournalResource::class;

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make([
                    TextEntry::make('name') ->size('lg')->weight(FontWeight::Bold),
                    TextEntry::make('user_id')->label('Owner')->formatStateUsing(fn($state)=>User::find($state)->full_name)->size('md')->weight(FontWeight::Medium)
                ])

            ]);
    }
}
