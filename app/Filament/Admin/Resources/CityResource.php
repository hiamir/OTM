<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\CityResource\Pages;
use App\Filament\Admin\Resources\CityResource\RelationManagers;
use App\Models\City;
use App\Traits\Data;
use App\Traits\HasFormComponent;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\HtmlString;

class CityResource extends Resource
{
    protected static ?string $model = City::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $slug = 'countries/states/cities';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
//                Forms\components\TextInput::make('state_id')
//                    ->required()
//                    ->numeric(),
//                Forms\components\TextInput::make('country_id')
//                    ->required()
//                    ->numeric(),
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('latitude')
                    ->required()
                    ->regex('/^(?=.+)(?:[1-9]\d*|0)?(?:\.\d+)?$/')
                    ->validationMessages([  'regex' => 'The :attribute must be Numeric characters.' ])
                    ->maxLength(45),
                Forms\Components\TextInput::make('longitude')
                    ->required()
                    ->regex('/^(?=.+)(?:[1-9]\d*|0)?(?:\.\d+)?$/')
                    ->validationMessages([  'regex' => 'The :attribute must be Numeric characters.' ])
                    ->maxLength(45),
                Forms\Components\TextInput::make('wikiDataId')
                    ->required()
                    ->regex('/^[\w]*$/')
                    ->validationMessages([  'regex' => 'The :attribute must be Alpha Numeric characters.' ])
                    ->maxLength(45),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
//                Tables\Columns\TextColumn::make('state_id')
//                    ->numeric()
//                    ->sortable(),
//                Tables\Columns\TextColumn::make('country_id')
//                    ->numeric()
//                    ->sortable(),
                Tables\Columns\TextColumn::make('name')->label('Cities')
                    ->formatStateUsing(fn(Model $record)=>$record->name)
                    ->size('xl')
                    ->description(fn(Model $record)=>new HtmlString('
                            <div class="flex flex-col text-sm dark:text-gray-400 text-gray-700 ">
                                    <div class="flex text-sm"><div class="flex flex-row"><span class="flex w-[100px]">GPS: </span><span class="flex">'.$record->latitude.', '. $record->longitude.'</span></div> </div>
                                    <div class="flex text-sm"><div class="flex flex-row"><span class="flex w-[100px]">Wiki Data ID: </span><span class="flex"> '.$record->wikiDataId.'</span></div></div>
                            </div>
                    '))
                    ->searchable(['name','state_code'])
                    ->sortable()
                    ->grow(false),
                Tables\Columns\TextColumn::make('latitude')
                    ->searchable()->hidden(true),
                Tables\Columns\TextColumn::make('longitude')
                    ->searchable()->hidden(true),
                Tables\Columns\TextColumn::make('wikiDataId')
                    ->searchable()->hidden(true),
                HasFormComponent::CreatedUpdated('created_at'),
                HasFormComponent::CreatedUpdated('updated_at'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make()->url(fn($record)
                    : string => Data::CityUrl('view', $record)),


                    Tables\Actions\EditAction::make()->url(fn($record)
                    : string => Data::CityUrl('edit', $record)),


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
            'index' => Pages\ListCities::route('/'),
            'cities' => Pages\ListCities::route('/{countryID}/{stateID}'),
            'view' => Pages\ViewCity::route('/{countryID}/{stateID}/{record}/view'),
            'create' => Pages\CreateCity::route('/{countryID}/{stateID}/create'),
            'edit' => Pages\EditCity::route('/{countryID}/{stateID}/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('country_id', Data::getParameter('countryID'))->where('state_id', Data::getParameter('stateID'));
    }
}
