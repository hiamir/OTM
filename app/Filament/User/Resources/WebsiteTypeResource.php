<?php

namespace App\Filament\User\Resources;

use App\Filament\User\Resources\WebsiteTypeResource\Pages;
use App\Filament\User\Resources\WebsiteTypeResource\RelationManagers;
use App\Models\WebsiteType;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Notifications\Notification;

class WebsiteTypeResource extends Resource
{
    protected static ?string $model = WebsiteType::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('identifier')
                    ->required()
                    ->unique()
                    ->maxLength(255),
                Forms\Components\TextArea::make('description')
                    ->rows(5)
                    ->maxLength(255)
                ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->formatStateUsing(fn($record)=>$record->name.' ('.$record->identifier.')')
                    ->description(fn($record) => $record->description)
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()->before(function ($record){
                    if ($record->websites()->doesntExist()) {
                        Notification::make()
                            ->title('Cannot delete record')
                            ->body('This record has related entries and cannot be deleted.')
                            ->danger()
                            ->send();

                        $this->halt(); // Prevent deletion
                    }
                }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageWebsiteTypes::route('/'),
        ];
    }
}
