<?php

namespace App\Filament\User\Resources;

use App\Filament\User\Resources\WebsitePageTypeResource\Pages;
use App\Filament\User\Resources\WebsitePageTypeResource\RelationManagers;
use App\Models\WebsitePageType;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class WebsitePageTypeResource extends Resource
{
    protected static ?string $model = WebsitePageType::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make([
                    TextInput::make('name')
                        ->required()
                        ->afterStateUpdated(fn(Set $set, $state) => $set('slug', Str::slug($state)))
                        ->maxLength(45)
                        ->debounce(500)
                        ->unique(ignoreRecord: true)
                        ->maxLength(255)
                        ->label('Page Type Name'),
                    TextInput::make('slug')
                        ->required()
                        ->maxLength(45)
                        ->readOnly()
                        ->unique(ignoreRecord: true)
                        ->maxLength(255)
                        ->label('Slug'),
                ])->columnSpanFull()

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->sortable()->searchable()->grow(false),
                Tables\Columns\TextColumn::make('slug')->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->modalWidth('lg')
                    ->mutateFormDataUsing(function($data){
                        $data['name']=ucwords($data['name']);
                        return $data;
                    }),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageWebsitePageTypes::route('/'),
        ];
    }
}
