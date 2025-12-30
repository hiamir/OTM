<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\HonorificResource\Pages;
use App\Filament\Admin\Resources\HonorificResource\RelationManagers;
use App\Models\Honorific;
use App\Models\HonorificType;
use App\Traits\HasFormComponent;
use Filament\Forms;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;

use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class HonorificResource extends Resource
{
    protected static ?string $model = Honorific::class;

//    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make()
                    ->columns(3)
                    ->schema([
                    Select::make('honorific_type_id')
                        ->label('Honorific Type')
                        ->required()
                        ->options(HonorificType::pluck('name', 'id')),
                    TextInput::make('name')
                        ->required()
                        ->maxLength(45),
                    TextInput::make('abbreviation')
                        ->maxLength(45),
                    Textarea::make('description')
                        ->required()
                        ->rows(4)
                        ->maxLength(65535)
                        ->columnSpanFull(),
                ])

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('honorific_type.name')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('abbreviation')
                    ->searchable(),
                HasFormComponent::CreatedUpdated('created_at'),
                HasFormComponent::CreatedUpdated('updated_at'),
            ])
            ->filters([
                SelectFilter::make('honorific_type_id')
                    ->label('Honorific type')
                    ->options(HonorificType::pluck('name', 'id')),
            ])
            ->actions([
                ActionGroup::make([
                    EditAction::make(),
                    DeleteAction::make(),
                ])
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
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
            'index' => Pages\ListHonorifics::route('/'),
            'create' => Pages\CreateHonorific::route('/create'),
            'edit' => Pages\EditHonorific::route('/{record}/edit'),
        ];
    }
}
