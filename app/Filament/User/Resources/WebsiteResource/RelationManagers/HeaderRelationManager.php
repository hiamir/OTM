<?php

namespace App\Filament\User\Resources\WebsiteResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Table;
use Guava\FilamentModalRelationManagers\Concerns\CanBeEmbeddedInModals;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class HeaderRelationManager extends RelationManager
{
    use CanBeEmbeddedInModals;

    protected static string $relationship = 'header';


    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                SpatieMediaLibraryFileUpload::make('logo_light')
                    ->required()
                    ->collection('omj_logo_light')
                    ->columnSpanFull(),
                SpatieMediaLibraryFileUpload::make('logo_dark')
                    ->required()
                    ->collection('omj_logo_dark')
                    ->columnSpanFull(),

            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([

                Tables\Columns\TextColumn::make('name')
                    ->extraAttributes(['class' => 'whitespace-normal break-words'])
                ->sortable(),
                SpatieMediaLibraryImageColumn::make('logo_light')
                    ->alignCenter()
                    ->collection('omj_logo_light'),
                  SpatieMediaLibraryImageColumn::make('logo_dark')
                      ->alignCenter()
                      ->collection('omj_logo_dark')
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()->label('Create Header')->modalHeading('Create Heading')->closeModalByClickingAway(false),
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
            ->emptyStateIcon('heroicon-o-bookmark');
    }
}
