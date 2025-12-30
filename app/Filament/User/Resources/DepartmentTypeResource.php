<?php

namespace App\Filament\User\Resources;

use App\Filament\User\Resources\DepartmentTypeResource\Pages;
use App\Filament\User\Resources\DepartmentTypeResource\RelationManagers;
use App\Models\DepartmentType;
use App\Traits\HasFormComponent;
use App\Traits\SpatieAccess;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DepartmentTypeResource extends Resource
{
    protected static ?string $model = DepartmentType::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

        protected static ?string $slug = 'organizations/department-types/';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                HasFormComponent::textName(),
                HasFormComponent::getPrefixFormComponent()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('prefix')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make()->modalWidth('md'),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ManageDepartmentTypes::route('/'),
            'department-types' => Pages\ManageDepartmentTypes::route('/{organizationID}/department-types'),
        ];
    }
}
