<?php

namespace App\Filament\User\Resources\WebsiteResource\Pages;

use App\Filament\User\Resources\WebsiteResource;
use AymanAlhattami\FilamentPageWithSidebar\Traits\HasPageSidebar;
use Filament\Actions;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class Images extends ManageRelatedRecords
{
    use HasPageSidebar;

    protected static string $resource = WebsiteResource::class;

    protected static string $relationship = 'images';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function getNavigationLabel(): string
    {
        return 'Images';
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Tables\Columns\TextColumn::make('name')
                    ->description(fn($record)=>$record->description),
                Tables\Columns\TextColumn::make('identifier'),
                SpatieMediaLibraryImageColumn::make('logo_light')
                    ->alignCenter()
                    ->collection('logos'),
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
                Tables\Actions\AssociateAction::make(),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                Tables\Actions\ViewAction::make()->closeModalByClickingAway(false),
                Tables\Actions\EditAction::make()->closeModalByClickingAway(false),
                Tables\Actions\DeleteAction::make()->closeModalByClickingAway(false),
                Tables\Actions\DissociateAction::make(),
                    ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DissociateBulkAction::make(),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('No entries yet')  // Custom heading
            ->emptyStateDescription('Create your first entry to get started')  // Custom description
            ->emptyStateIcon('heroicon-o-x-mark');
    }
}
