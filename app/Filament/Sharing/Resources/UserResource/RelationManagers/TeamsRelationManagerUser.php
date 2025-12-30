<?php

namespace App\Filament\Sharing\Resources\UserResource\RelationManagers;

use App\Models\Department;
use App\Models\Team;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class TeamsRelationManagerUser extends RelationManager
{
    protected static string $relationship = 'teams';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('teams')
                    ->preload()
                    ->options(function () {
                        $departments = Team::pluck('department_id', 'id');
                        $array = [];
                        foreach ($departments as $key => $value) {
                            $array[$key] = Department::find($value)->department_data->name;
                        }
                        return $array;
                    })
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('department_id')->modelLabel('Team')
            ->columns([
                Tables\Columns\TextColumn::make('department_id')
                    ->label('Department')
                    ->formatStateUsing(fn(Model $record) => $record->department->department_data->name),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\AttachAction::make()
                    ->preloadRecordSelect()
                    ->closeModalByClickingAway(false)
                    ->attachAnother(false)
                    ->recordTitle(fn (Model $record) => $record->department->department_data->name)
            ])
            ->actions([
                Tables\Actions\DetachAction::make()
                ->modalHeading(fn (Model $record) => 'Detach '.$record->department->department_data->name.'?'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
