<?php

namespace App\Filament\User\Resources;

use App\Filament\User\Resources\DepartmentDataSubSpecialityResource\Pages;
use App\Filament\User\Resources\DepartmentDataSubSpecialityResource\RelationManagers;
use App\Models\DepartmentDataSubSpeciality;
use App\Traits\Data;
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

class DepartmentDataSubSpecialityResource extends Resource
{
    protected static ?string $model = DepartmentDataSubSpeciality::class;

//    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';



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
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make() ->modalWidth('md'),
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
            'index' => Pages\ManageDepartmentDataSubSpecialities::route('/'),
            'department_data_sub_specialities'=> Pages\ManageDepartmentDataSubSpecialities::route('/{department_data_id}/{department_data_speciality_id}')
        ];
    }
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('department_data_speciality_id',Data::getParameter('department_data_speciality_id'));
    }
}
