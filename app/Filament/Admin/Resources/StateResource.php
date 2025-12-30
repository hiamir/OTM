<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Actions\SubAction;
use App\Filament\Admin\Resources\StateResource\Pages;
use App\Filament\Admin\Resources\StateResource\RelationManagers;
use App\Models\State;
use App\Models\StateType;
use App\Traits\Data;
use App\Traits\HasFormComponent;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\Colors\Color;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class StateResource extends Resource
{
    protected static ?string $model = State::class;

    protected static ?string $slug = 'countries/states';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

               Select::make('state_type_id')
                   ->label('State Category')
                   ->options(StateType::pluck('name','id'))
                    ->required(),
               TextInput::make('name')
                    ->required()
                   ->alpha()
                    ->maxLength(255),
               TextInput::make('state_code')
                    ->required()
                   ->integer()
                    ->maxLength(45),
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
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
//                Tables\Columns\TextColumn::make('state_type.name')
//                    ->numeric()
//                    ->sortable(),
//                Tables\Columns\TextColumn::make('country.name')
//                    ->numeric()
//                    ->sortable(),

                Tables\Columns\TextColumn::make('name')->label('States')
                    ->formatStateUsing(fn(Model $record)=>$record->name.' ('.$record->state_code.')')
                    ->size('xl')
                    ->description(fn(Model $record)=>$record->state_type->name.' ('.$record->latitude.','.$record->longitude.')')
                    ->searchable(['name','state_code'])
                    ->sortable()
                ->grow(false),
                Tables\Columns\TextColumn::make('state_code')->hidden(true)
                    ->searchable(),
                Tables\Columns\TextColumn::make('latitude')
                    ->formatStateUsing(fn(Model $record)=>' ('.$record->latitude.','.$record->longitude.')')
                    ->searchable(['latitude','longitude'])->hidden(true),
                Tables\Columns\TextColumn::make('longitude')->hidden('true')
                    ->searchable(),
                HasFormComponent::CreatedUpdated('created_at'),
                HasFormComponent::CreatedUpdated('updated_at'),
            ])
            ->filters([
                //
            ])
            ->actions([
                              SubAction::make('cities')->run(fn($record): string => Data::StateUrl('cities', $record)),

                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make()->url(fn($record)
                    : string => Data::StateUrl('edit', $record)),

                    Tables\Actions\ViewAction::make()->url(fn($record)
                    : string => Data::StateUrl('view', $record)),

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
            'index' => Pages\ListStates::route('/'),
            'states' => Pages\ListStates::route('/{countryID}'),
            'create' => Pages\CreateState::route('/{countryID}/create'),
            'view' => Pages\ViewState::route('/{countryID}/{record}/view'),
            'edit' => Pages\EditState::route('/{countryID}/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('country_id', Data::getParameter('countryID'));
    }
}
