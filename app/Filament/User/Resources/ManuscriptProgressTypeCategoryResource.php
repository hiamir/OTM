<?php

namespace App\Filament\User\Resources;

use App\Filament\User\Resources\ManuscriptProgressTypeCategoryResource\Pages;
use App\Filament\User\Resources\ManuscriptProgressTypeCategoryResource\RelationManagers;
use App\Models\DepartmentData;
use App\Models\ManuscriptProgressTypeCategory;
use App\Models\ManuscriptProgressTypeCategoryGroup;
use App\Models\Role;
use App\Tables\Columns\ManuscriptTagRoles;
use App\Traits\Data;
use App\Traits\SpatieAccess;
use Closure;
use Filament\Actions\ActionGroup;
use Filament\Forms;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class ManuscriptProgressTypeCategoryResource extends Resource
{
    protected static ?string $model = ManuscriptProgressTypeCategory::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';



    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(1)
                    ->schema([
                        Select::make('manuscript_progress_type_category_group_id')
                            ->label('Category Group')
                            ->placeholder('Select Group')
                            ->required()
                            ->options(ManuscriptProgressTypeCategoryGroup::all()->pluck('name', 'id')->toArray())->columnSpanFull(),
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)->columnSpanFull()
                            ->reactive()
                            ->afterStateUpdated(function (Set $set, $state)
                            {
                                $set('name', ucwords($state));
                                $set('slug', Str::slug($state));
                            }),
                        TextInput::make('slug')->disabled()->required(),
                        TextInput::make('icon')->required(),
                        TextInput::make('description')
                            ->required()
                            ->maxLength(255)->columnSpanFull(),


                        Select::make('roles')
                            ->multiple()
                            ->label('Authorize')
                            ->placeholder('Select Roles')
                            ->required()
                            ->options(function ($context, $record,$state) {
                                if ($context == 'create') {
                                    return Role::all()->pluck('name', 'id')->toArray();
                                }
                             $roles=   Role::all()->pluck('name', 'id')->toArray();
                            return($roles);
                            })->columnSpanFull()

                    ])

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\Layout\Split::make([
                    IconColumn::make('icon')->size('lg')->grow(false),
                    IconColumn::make('id')
                        ->size('lg')
                        ->boolean()
                        ->trueIcon(fn(Model $record) => $record->icon)
                        ->falseIcon('heroicon-o-x-circle')
                        ->grow(false),
                    Tables\Columns\Layout\Stack::make([
                        Tables\Columns\TextColumn::make('name')->html()->formatStateUsing(function($record, $state){
                            return $state.' ('.$record->slug.')'. new HtmlString('<div class="inline ml-2 text-xs uppercase bg-red-600/[0.5] rounded  p-1 px-2">'.
                            $record->manuscript_progress_type_category_group->name
                                    .'</div>');
                        }),
//                        Tables\Columns\TextColumn::make('roles')->badge()->formatStateUsing(fn($state)=>Role::findById(\Safe\json_decode($state)[0])->name)->visible(fn($state)=>$state!=='null')
                        Tables\Columns\TextColumn::make('roles')->badge()->formatStateUsing(fn($state)=>Role::findById($state)->name)->extraAttributes(['class'=>'mt-2'])
                    ]),
                    Tables\Columns\TextColumn::make('description')->alignRight(),

                ]),


            ])

            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                Tables\Actions\EditAction::make()->modalWidth('md'),
                Tables\Actions\DeleteAction::make(),
    ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
//                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageManuscriptProgressTypeCategories::route('/'),
        ];
    }
}
