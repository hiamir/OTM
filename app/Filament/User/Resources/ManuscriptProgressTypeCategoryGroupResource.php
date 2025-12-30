<?php

namespace App\Filament\User\Resources;

use App\Filament\User\Resources\ManuscriptProgressTypeCategoryGroupResource\Pages;
use App\Filament\User\Resources\ManuscriptProgressTypeCategoryGroupResource\RelationManagers;
use App\Models\ManuscriptProgressTypeCategoryGroup;
use Filament\Actions\ActionGroup;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class ManuscriptProgressTypeCategoryGroupResource extends Resource
{
    protected static ?string $model = ManuscriptProgressTypeCategoryGroup::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make([
                    TextInput::make('name')
                        ->required()
                        ->maxLength(255)->columnSpanFull()
                        ->live(onBlur: true)
                        ->afterStateHydrated(function (Set $set, $state)
                        {
                            $set('slug',Str::slug($state));
                            $set('name', ucwords($state));
                        })
                        ->afterStateUpdated(function (Set $set, $state)
                        {
                            $set('slug',Str::slug($state));
                            $set('name', ucwords($state));
                        }),
                    TextInput::make('slug')->disabled(true)
                        ->required(),
                    TextInput::make('order')
                        ->integer()
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->minValue(1)
                ])->columnSpanFull()

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name'),
                Tables\Columns\TextColumn::make('order')
            ])->defaultSort('order','asc')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make()->mutateFormDataUsing(function($data){
                        $data['slug']=Str::slug($data['name']);
                        return $data;
                    })->modalWidth('md')->modelLabel('Category group')->closeModalByClickingAway(false),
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
            'index' => Pages\ManageManuscriptProgressTypeCategoryGroups::route('/'),
        ];
    }
}
