<?php

namespace App\Filament\User\Resources;

use App\Filament\User\Resources\DepartmentResource\Pages;
use App\Filament\User\Resources\DepartmentResource\RelationManagers;
use App\Models\Department;
use App\Models\DepartmentData;
use App\Traits\Data;
use App\Traits\SpatieAccess;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class DepartmentResource extends Resource
{
    protected static ?string $model = Department::class;

    protected static ?string $slug = 'organizations/departments';

//    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';



    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Select::make('department_data_id')
                    ->label('Department')
                    ->options(function ($context, $record) {
                        $organizationDepartments = DepartmentData::where('organization_id', Data::getParameter('organizationID'))->pluck('id')->toArray();
                        if ($context == 'create') {
                            return DepartmentData::whereNotIn('id', $organizationDepartments)->pluck('name', 'id');
                        }

                        $organizationDepartments = (array_diff([$record->department_data_id], $organizationDepartments));
                        return DepartmentData::whereNotIn('id', $organizationDepartments)->pluck('name', 'id');
                    })
                    ->searchable()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
//                Tables\Columns\TextColumn::make('organization.name')
//                    ->searchable(),
                Tables\Columns\TextColumn::make('department_data.name')
                    ->label('Department')
                    ->numeric()
                    ->sortable(),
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
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make()->url(fn($record): string => Data::DepartmentUrl('edit', $record)),
                    Tables\Actions\DeleteAction::make()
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
            'index' => Pages\ListDepartments::route('/'),
            'departments' => Pages\ListDepartments::route('/{organizationID}'),
            'create' => Pages\CreateDepartment::route('/{organizationID}/create'),
            'view' => Pages\ViewDepartment::route('/{organizationID}/{record}/view'),
            'edit' => Pages\EditDepartment::route('/{organizationID}/{record}/edit'),

        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('organization_id', Data::getParameter('organizationID'));
    }
}
