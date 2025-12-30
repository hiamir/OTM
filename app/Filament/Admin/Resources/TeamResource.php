<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\TeamResource\Pages;
use App\Filament\Admin\Resources\TeamResource\RelationManagers;
use App\Models\Department;
use App\Models\Organization;
use App\Models\Team;
use Carbon\Carbon;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Support\Colors\Color;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TeamResource extends Resource
{
    protected static ?string $model = Team::class;

//    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('organization_id')
                    ->reactive()
                    ->label('Organization')
                    ->preload()
                    ->searchable()
                    ->optionsLimit(100)
                    ->noSearchResultsMessage('No organizations found.')
                    ->loadingMessage('Loading organizations...')
                    ->options(Organization::pluck('name', 'id')),

                Select::make('department_id')
                    ->label('Department')
                    ->relationship(name: 'department_data', titleAttribute: 'name')
                    ->options(function (Get $get) {
                        $departments = Department::with('department_data')->where('organization_id', $get('organization_id'))->get();
                        $array = [];
                        if ($departments !== null) {
                            foreach ($departments as $department) {
                                $array[$department->id] = $department->department_data->name;
                            }
                        }
                        return $array;
                    })
                    ->disabled(fn(Get $get) => (Department::where('organization_id', $get('organization_id'))->count() === 0))
                    ->required()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\Layout\Split::make([
                    Tables\Columns\Layout\Stack::make([
                        TextColumn::make('organization.name')
                            ->numeric()
                            ->size('xl')
                            ->color(Color::Emerald)
                            ->weight('bold')
                            ->sortable(),
                        TextColumn::make('department.department_data.name')
                            ->numeric()
                            ->size('xl')
                            ->color(Color::Gray)
                            ->sortable(),

                    ]),
                    Tables\Columns\Layout\Stack::make([
                    TextColumn::make('created_at')
                        ->formatStateUsing(fn($state)=>'Created: '.Carbon::make($state)->diffForHumans())
                        ->sortable()
                        ->size('xs')
                        ->color(Color::Gray)
                        ->grow(false)
                        ->toggleable(isToggledHiddenByDefault: true)
                        ->alignEnd()

                        ->alignRight(),

                    TextColumn::make('updated_at')
                        ->formatStateUsing(fn($state)=>'Updated: '.Carbon::make($state)->diffForHumans())
                        ->sortable()
                        ->size('xs')
                        ->color(Color::Gray)
                        ->toggleable(isToggledHiddenByDefault: true)
                        ->grow(false)
                        ->alignEnd()
                        ->alignRight(),

                ])->grow(false)->alignRight(),
                ]),

            ])
            ->filters([
                //
            ])
            ->actions([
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageTeams::route('/'),
        ];
    }
}
