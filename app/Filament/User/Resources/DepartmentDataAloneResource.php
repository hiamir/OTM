<?php

namespace App\Filament\User\Resources;

use App\Filament\Actions\SubAction;
use App\Filament\User\Resources\DepartmentDataAloneResource\Pages;
use App\Filament\User\Resources\DepartmentDataAloneResource\RelationManagers;
use App\Models\DepartmentData;
use App\Models\DepartmentType;
use App\Traits\Data;
use App\Traits\HasFormComponent;
use App\Traits\SpatieAccess;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\Colors\Color;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DepartmentDataAloneResource extends Resource
{
    protected static ?string $model = DepartmentData::class;

    protected static ?string $navigationLabel = 'Department Data';

    protected static ?string $modelLabel =  'Department Data';

//    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

        protected static ?string $slug = 'organizations/department-data/';



    public static function form(Form $form): Form
    {
        return $form
            ->schema([
              HasFormComponent::getDepartmentDataTypeFormComponent(),
                HasFormComponent::getPrefixFormComponent(DepartmentDataResource::class),
              HasFormComponent::textName(),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->formatStateUsing(fn($record)=>$record->prefix.' '.$record->name)
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('department_type.name')
                    ->searchable()->sortable(),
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
               Tables\Actions\Action::make('specialities')
                   ->label(fn($record)=>'Specialities ('.($record->department_data_specialities->count().')'))
                   ->color(fn($record)=>($record->department_data_specialities->count()===0)?Color::Gray:Color::Orange)
                   ->url(fn($record)=>DepartmentDataSpecialityResource::getUrl('department_data_specialities',['department_data_id'=>$record->id])),
                Tables\Actions\ActionGroup::make([
                Tables\Actions\EditAction::make()
                    ->modalWidth('md'),
                Tables\Actions\DeleteAction::make(),
                    ])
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
            'index' => Pages\ManageDepartmentDataAlone::route('/'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereNull('organization_id');
    }
}
