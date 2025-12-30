<?php

namespace App\Filament\User\Resources;

use App\Filament\User\Resources\WebsitePageContentTypeResource\Pages;
use App\Filament\User\Resources\WebsitePageContentTypeResource\RelationManagers;
use App\Models\WebsitePageContentType;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class WebsitePageContentTypeResource extends Resource
{
    protected static ?string $model = WebsitePageContentType::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make([
                    TextInput::make('name')
                        ->required()
                        ->reactive()
                        ->unique(ignoreRecord: true)
                        ->maxLength(255)
                        ->label('Content Type Name')
                        ->autofocus(),
//                        ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),

                    Forms\Components\TextInput::make('slug')
                        ->required()
                        ->unique(ignoreRecord: true),
                ])->columnSpanFull()

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('slug')->sortable()->searchable(),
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
                ->closeModalByClickingAway(false)
                ->mutateFormDataUsing(function($data){
                    $data['name']=ucwords($data['name']);
                    $data['slug']=Str::slug($data['name']);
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
            'index' => Pages\ManageWebsitePageContentTypes::route('/'),
        ];
    }
}
