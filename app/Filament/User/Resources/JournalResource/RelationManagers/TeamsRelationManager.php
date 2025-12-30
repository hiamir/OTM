<?php

namespace App\Filament\User\Resources\JournalResource\RelationManagers;

use App\Models\Role;
use App\Models\Team;
use App\Models\User;
use App\Traits\Data;
use App\Traits\Eloquent;
use Closure;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\Layout\Panel;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\HtmlString;

class TeamsRelationManager extends RelationManager
{
    protected static string $relationship = 'teams';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->orderBy('order', 'desc');
    }

//    public function mount(): void
//    {
//        $this->form->fill();
//    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255)->columnSpanFull(),


                Forms\Components\TextInput::make('order')
                    ->reactive()
                    ->required()
                    ->integer()
                    ->minValue(1)
                    ->rules([
                        fn($livewire, Get $get, $context): Closure => function (string $attribute, $value, Closure $fail) use ($get, $livewire, $context) {
                            $ownerID = $livewire->ownerRecord->id;
                            $findTeamOrder = Team::where('journal_id', $ownerID)->where('order', $get('order'))->get()->count();
                            if ($context == 'create' && $findTeamOrder > 0) {
                                $fail("The order no. {$value} already taken.");
                            }
                        },
                    ])->columnSpanFull(),


                Forms\Components\Select::make('team_has_roles.role_id')
                    ->afterStateHydrated(fn(Select $component, $state, $record) => (($record !== null) ? ($component->state($record->team_has_roles()->pluck('role_id'))) : $component->state([])))
                    ->options(Role::whereIn('name', Eloquent::get_default_roles())->pluck('name', 'id'))
                    ->reactive()
                    ->multiple()
                    ->searchable()
                    ->required()
                    ->columnSpanFull(),

//                Forms\components\Select::make('team_has_users.user_id')->reactive()
//                    ->options(function (Get $get) {
//                        return (count($get('team_has_users.role_id')) > 0) ? User::whereHas('roles', function ($sub_query) use ($get) {
//                            $roleArray = [];
//                            foreach ($get('team_has_users.role_id') as $roleID) {
//                                $roleArray[$roleID] = Eloquent::get_role_name_from_id($roleID);
//                            }
//
//                            $sub_query->whereIn('name', $roleArray);
//                        })->get()->pluck('full_name', 'id') : [];
//                    })
//                    ->multiple()->searchable()->columnSpanFull(),


                Forms\Components\Select::make('team_has_users.user_id')
                    ->afterStateHydrated(fn(Select $component, $state, $record) => (($record !== null) ? ($component->state($record->team_has_users()->pluck('user_id'))) : $component->state([])))
                    ->options(function (Get $get) {
                        return (count($get('team_has_roles.role_id')) > 0) ? User::whereHas('roles', function ($sub_query) use ($get) {
                            $roleArray = [];
                            foreach ($get('team_has_roles.role_id') as $roleID) {
                                $roleArray[$roleID] = Eloquent::get_role_name_from_id($roleID);
                            }

                            $sub_query->whereIn('name', $roleArray);
                        })->get()->pluck('full_name', 'id') : [];
                    })
                    ->reactive()
                    ->multiple()
                    ->searchable()
                    ->required()
                    ->columnSpanFull(),

            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\Layout\Split::make([
                    Tables\Columns\Layout\Stack::make([
                        Tables\Columns\TextColumn::make('name')->columnSpanFull()->weight('semibold'),
                    ]),
                    Tables\Columns\TextColumn::make('order')->sortable()->badge()->alignRight(),
                ]),

                Panel::make([
                    Stack::make([
                        TextColumn::make('team_has_roles.role_id')
                            ->color('warning')
                            ->formatStateUsing(function ($state) {
                                return ($state !== null) ? Eloquent::get_role_name_from_id($state) : 'No roles available';
                            })
                            ->badge()->description(function () {
                                return new HtmlString('<div class="font-medium uppercase text-xs text-gray-500">Roles</div>');
                            }, position: 'above'),




                        TextColumn::make('team_has_users')
                        ->default('N/A')
                            ->formatStateUsing(fn ($state)=> ($state instanceof User)?(count($state->pluck('id')) !== 0  ) ? Data::getFullName($state) : 'No users available' :'No users available' )
                            ->badge()
                            ->icon(fn($state)=>(!$state instanceof User)?'heroicon-s-x-circle':'')
                            ->color(fn($state)=>($state instanceof User) ?'primary':'danger')
                            ->description(function () {
                                return new HtmlString('<div class="font-normal uppercase text-xs text-gray-500">Users</div>');
                            }, position: 'above')
                            ->extraAttributes(fn($state)=>['class' =>($state instanceof Collection) ?'mt-3':'mt-3' ])
                    ])->space(6),
                ])->extraAttributes(['class'=>'mt-3'])


            ])
            ->recordUrl(null)
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->mutateFormDataUsing(function ($data) {
                        $data['name'] = ucwords($data['name']);
                        return $data;
                    })
                    ->closeModalByClickingAway(false)
                    ->modalWidth('lg'),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make()
                        ->mutateFormDataUsing(function ($data) {
                            $data['name'] = ucwords($data['name']);
                            return $data;
                        })
                        ->after(function ($record, $data) {
                            $record->team_has_roles()->sync($data['team_has_roles']['role_id']);
                            $roles = ($record->team_has_roles()->pluck('role_id')->toArray());
                            $roleUsers = User::whereHas('roles', function ($q) use ($roles) {
                                $q->whereIn('id', $roles);
                            })->get()->pluck('id');
                            $teamUsers = (array_intersect($roleUsers->toArray(), $data['team_has_users']['user_id']->toArray()));
                            $record->team_has_users()->sync($teamUsers);
                        })
                        ->closeModalByClickingAway(false)
                        ->modalWidth('lg'),
                    Tables\Actions\DeleteAction::make(),
                ])

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
