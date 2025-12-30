<?php

namespace App\Filament\User\Resources;

use App\Filament\User\Resources\ManucriptProgressSchemaResource\Pages;
use App\Filament\User\Resources\ManucriptProgressSchemaResource\RelationManagers;
use App\Filament\User\Resources\ManuscriptProgressSchemaResource\Pages\ViewManuscriptProgressSchema;
use App\Filament\User\Resources\ManuscriptProgressSchemaResource\RelationManagers\CategoryGroupRelationManager;
use App\Models\ManuscriptProgressSchema;
use App\Models\ManuscriptProgressTypeCategory;
use App\Models\Role;
use Closure;
use Filament\Forms;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\Colors\Color;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Pipeline;

class ManuscriptProgressSchemaResource extends Resource
{
    public static $getNames = [];
    public static $groupID = null, $categoryID = null;
    protected static ?string $model = ManuscriptProgressSchema::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(1)
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        Repeater::make('progress')
                            ->schema([
//                                Select::make('group')
//                                    ->hiddenLabel()
//                                    ->placeholder('Select a group')
//                                    ->options(ManuscriptProgressTypeCategoryGroup::all()
//                                        ->pluck('name', 'id')
//                                        ->toArray())
//                                    ->required(),
                                Select::make('name')
                                    ->hiddenLabel()
                                    ->placeholder('Select a name')
                                    ->options(ManuscriptProgressTypeCategory::all()
                                        ->pluck('name', 'id')
                                        ->toArray())
                                    ->required(),
                                Select::make('role_id')
                                    ->hiddenLabel()
                                    ->multiple()
                                    ->label('Role')
                                    ->placeholder('Select a Role')
                                    ->required()
                                    ->options(Role::all()->pluck('name', 'id')->toArray())
                            ])
                            ->grid(4)->orderColumn()
                    ])

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\Layout\Split::make([
                    Tables\Columns\TextColumn::make('name')
                        ->formatStateUsing(function ($state) {
                     return       Pipeline::send($state)
                                ->through([
                                    function ($state, Closure $next) {
                                        if ($state == 'OMJ') {
                                            $state="OMJ Exists";
                                            return $next($state);
                                        }
                                        return $next($state);
                                    },
                                    function ($state, Closure $next) {
                                        // ...
                                        return $next($state);
                                    },
                                ])
                                ->then(fn($state) => $state);
                        }),
//                    Tables\Columns\TextColumn::make('name')->formatStateUsing(fn($state) => new HtmlString('<span class="text-xl font-bold pb-2 text-gray-600 dark:text-gray-200">' ." $state ". '</span>')),
                ]),

//                ManuscriptSchemaTags::make('progress')
            ])
//            ->recordUrl(null)
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('Phases')
                    ->icon('heroicon-o-light-bulb')
//                    ->button()->size('xs')
                    ->color(Color::Amber)
                    ->url(fn($record) => ManuscriptProgressSchemaHasCategoryGroupResource::getUrl('phases', ['schemaID' => $record])),
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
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
           CategoryGroupRelationManager::make()
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListManuscriptProgressSchemas::route('/'),
            'create' => Pages\CreateManuscriptProgressSchema::route('/create'),
            'edit' => Pages\EditManuscriptProgressSchema::route('/{record}/edit'),
            'view' => ViewManuscriptProgressSchema::route('/{record}'),
        ];
    }
}
