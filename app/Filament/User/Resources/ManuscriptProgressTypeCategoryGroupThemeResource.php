<?php

namespace App\Filament\User\Resources;

use App\Filament\User\Resources\ManuscriptProgressTypeCategoryGroupThemeResource\Pages;
use App\Filament\User\Resources\ManuscriptProgressTypeCategoryGroupThemeResource\RelationManagers;
use App\Models\ManuscriptProgressTypeCategoryGroup;
use App\Models\ManuscriptProgressTypeCategoryGroupTheme;
use Filament\Forms;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ManuscriptProgressTypeCategoryGroupThemeResource extends Resource
{
    public static array $arr = [];
    protected static ?string $model = ManuscriptProgressTypeCategoryGroupTheme::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make([
                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->maxLength(255),
                    Repeater::make('progress')
                        ->schema([
                            Select::make('category_group_id')
                                ->required()
                                ->name('Category Group')
                                ->reactive()
                                ->hiddenLabel()
                                ->placeholder('Select a Group name')
                                ->options(ManuscriptProgressTypeCategoryGroup::all()->pluck('name', 'id')->toArray())
                                ->disableOptionWhen(function ($value, $state, Get $get) {
                                    return collect($get('../*.category_group_id'))
                                        ->reject(fn($id) => $id == $state)
                                        ->filter()
                                        ->contains($value);
                                })
                                ->required(),
                        ])->grid(3)->orderColumn()
                ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ManageManuscriptProgressTypeCategoryGroupThemes::route('/'),
        ];
    }
}
