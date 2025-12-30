<?php

namespace App\Filament\User\Resources\WebsiteResource\Pages;

use App\Filament\User\Resources\WebsiteResource;
use App\Models\Website;
use AymanAlhattami\FilamentPageWithSidebar\Traits\HasPageSidebar;
use Filament\Actions;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class Metrics extends ManageRelatedRecords
{
    use HasPageSidebar;

    protected static string $resource = WebsiteResource::class;

    protected static string $relationship = 'metrics';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public string|int|null|\Illuminate\Database\Eloquent\Model $record;


    public static function getNavigationLabel(): string
    {
        return 'Metrics';
    }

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
                    ->closeModalByClickingAway(false) ->modalWidth('lg'),
                Tables\Actions\AssociateAction::make(),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make()->closeModalByClickingAway(false)->modalWidth('lg'),
                    Tables\Actions\EditAction::make()->closeModalByClickingAway(false)->modalWidth('lg'),
                    Tables\Actions\DeleteAction::make()->closeModalByClickingAway(false)->modalWidth('lg'),
                    Tables\Actions\DissociateAction::make()->modalWidth('lg'),
                ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DissociateBulkAction::make(),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]) ->emptyStateHeading('No entries yet')  // Custom heading
            ->emptyStateDescription('Create your first entry to get started')  // Custom description
            ->emptyStateIcon('heroicon-o-x-mark');
    }
}
