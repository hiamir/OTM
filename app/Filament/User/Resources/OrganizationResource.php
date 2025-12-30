<?php

namespace App\Filament\User\Resources;

use App\Filament\Actions\SubAction;
use App\Filament\User\Resources\OrganizationResource\Pages;
use App\Filament\User\Resources\OrganizationResource\RelationManagers;
use App\Models\Organization;
use App\Traits\Data;
use App\Traits\HasFormComponent;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Grid;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrganizationResource extends Resource
{
    protected static ?string $model = Organization::class;

//    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Fieldset::make()->label('Organization')->schema([Grid::make(2)->schema([HasFormComponent::selectOrganizationTypeComponent(), HasFormComponent::textName(), HasFormComponent::textAbbreviation()])]),
                Fieldset::make()->label('Place')->schema([Grid::make(3)->schema([HasFormComponent::selectCountryFormComponent(), HasFormComponent::selectStateFormComponent(), HasFormComponent::selectCityFormComponent()])]),
                Fieldset::make()->label('Domains')->schema([Grid::make(1)->schema([HasFormComponent::repeaterDomains()->grid(['sm' => 1, 'md' => 2, 'lg' => 3, 'xl'])])]),
                Fieldset::make()->label('Websites')->schema([Grid::make(1)->schema([HasFormComponent::repeaterWebsites()->grid(['sm' => 1, 'md' => 2, 'lg' => 3, 'xl' => 4])])]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('organization_type.name')->numeric()->sortable(),
                TextColumn::make('name')->formatStateUsing(fn($record,$state)=>($record->abbreviation!==null)?$state.' ('.$record->abbreviation.')':$state)->searchable(),
                TextColumn::make('country.name')->numeric()->sortable(),
                TextColumn::make('state.name')->numeric()->sortable(),
                TextColumn::make('city.name')->numeric()->sortable(),
                HasFormComponent::CreatedUpdated('created_at'),
                HasFormComponent::CreatedUpdated('updated_at'),
            ])
            ->filters([
                SelectFilter::make('organization_type_id')->label('Organization Type')->relationship('organization_type', 'name'),
                SelectFilter::make('country_id')->label('Country')->relationship('country', 'name')->searchable()
            ])
            ->actions([
                SubAction::make('Departments')->run(fn($record): string => Data::OrganizationUrl('department-data', $record)),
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
            'index' => Pages\ListOrganizations::route('/'),
            'create' => Pages\CreateOrganization::route('/create'),
            'view' => Pages\ViewOrganization::route('/{record}/view'),
            'edit' => Pages\EditOrganization::route('/{record}/edit'),
        ];
    }
}
