<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\HonorificTypeResource\Pages;
use App\Filament\Admin\Resources\HonorificTypeResource\RelationManagers;
use App\Models\HonorificType;
use App\Traits\HasFormComponent;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class HonorificTypeResource extends Resource
{
    protected static ?string $model = HonorificType::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                HasFormComponent::CreatedUpdated('created_at'),
                HasFormComponent::CreatedUpdated('updated_at'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ])

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHonorificTypes::route('/'),
            'create' => Pages\CreateHonorificType::route('/create'),
            'edit' => Pages\EditHonorificType::route('/{record}/edit'),
        ];
    }
}
