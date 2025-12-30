<?php

namespace App\Filament\User\Resources;

use App\Filament\Actions\SubAction;
use App\Filament\User\Resources\DepartmentDataSpecialityResource\Pages;
use App\Filament\User\Resources\DepartmentDataSpecialityResource\RelationManagers;
use App\Models\DepartmentDataSpeciality;
use App\Traits\Data;
use App\Traits\HasFormComponent;
use App\Traits\SpatieAccess;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\Colors\Color;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class DepartmentDataSpecialityResource extends Resource
{
    protected static ?string $model = DepartmentDataSpeciality::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $slug = 'organizations/department-data/department-data-specialities';



    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                HasFormComponent::textName()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('SubSpecialities')
                    ->label(fn($record)=>'Sub-specialities ('.($record->department_data_sub_specialities->count().')'))
                    ->color(fn($record)=>($record->department_data_sub_specialities->count()===0)?Color::Gray:Color::Orange)
                    ->url(fn($record)=>DepartmentDataSubSpecialityResource::getUrl('department_data_sub_specialities',['department_data_id'=>Data::getParameter('department_data_id'),'department_data_speciality_id'=>$record->id])),
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make()->modalWidth('md'),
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
            'index' => Pages\ManageDepartmentDataSpecialities::route('/'),
            'department_data_specialities'=> Pages\ManageDepartmentDataSpecialities::route('/{department_data_id}')
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('department_data_id',Data::getParameter('department_data_id'));
    }
}
