<?php

namespace App\Filament\User\Resources\WebsiteResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Table;
use Guava\FilamentModalRelationManagers\Concerns\CanBeEmbeddedInModals;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ImagesRelationManager extends RelationManager
{
    use CanBeEmbeddedInModals;

    protected static string $relationship = 'images';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Fieldset::make('Image/Logo')
                    ->schema([
                Grid::make([
                    'default' => 1,
                    'sm' => 2,
                    'md' => 3,
                    'lg' => 4,
                    'xl' => 6,
                    '2xl' => 8,
                ])
                    ->schema([



                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->columnSpan(1)
                        ->maxLength(255)
                        ->columnSpan(['default' => 1,
                            'sm' => 2,
                            'md' => 3,
                            'lg' => 2,
                            'xl' => 3,
                            '2xl' => 4,]),
                    Forms\Components\TextInput::make('identifier')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->columnSpan(1)
                        ->maxLength(255)->columnSpan(['default' => 1,
                            'sm' => 2,
                            'md' => 3,
                            'lg' => 2,
                            'xl' => 3,
                            '2xl' => 4,]),
                        Checkbox::make('is_company_logo')->inline()->columnSpanFull() ,
                            ])->columnSpanFull(),
                    ])->columnSpanFull(),
                    Forms\Components\TextArea::make('description')
                        ->required()
                        ->rows(5)
                        ->maxLength(255)->columnSpanFull(),
                    SpatieMediaLibraryFileUpload::make('logo')
                        ->required()
                        ->collection('logos')
                        ->columnSpanFull(),



            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                ->description(fn($record)=>$record->description),
                Tables\Columns\TextColumn::make('identifier'),
                SpatieMediaLibraryImageColumn::make('logo_light')
                    ->alignCenter()
                    ->collection('logos'),

            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()->label('Create Image')->modalHeading('Create Image')->closeModalByClickingAway(false),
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
