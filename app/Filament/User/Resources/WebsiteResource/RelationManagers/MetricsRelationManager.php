<?php

namespace App\Filament\User\Resources\WebsiteResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Guava\FilamentModalRelationManagers\Concerns\CanBeEmbeddedInModals;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MetricsRelationManager extends RelationManager
{
    use CanBeEmbeddedInModals;

    protected static string $relationship = 'metrics';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make([
                TextInput::make('name')
                    ->label('Metric Name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('value')
                    ->label('Value')
                    ->numeric()
                    ->required(),

                TextInput::make('unit')
                    ->label('Unit')
                    ->maxLength(50),
                    ])->columnSpanFull()
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('value')
                    ->label('Value')
                    ->sortable(),

                TextColumn::make('name')
                    ->label('Metric Name')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('unit')
                    ->label('Unit')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->closeModalByClickingAway(false)

                ->modalWidth('lg'),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                Tables\Actions\ViewAction::make()->closeModalByClickingAway(false),
                Tables\Actions\EditAction::make()->closeModalByClickingAway(false),
                Tables\Actions\DeleteAction::make()->closeModalByClickingAway(false),
                ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('No entries yet')  // Custom heading
            ->emptyStateDescription('Create your first entry to get started')  // Custom description
            ->emptyStateIcon('heroicon-o-x-mark');
    }
}
