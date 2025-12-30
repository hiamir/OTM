<?php

namespace App\Filament\User\Resources;

use App\Filament\User\Resources\DocumentTypeResource\Pages;
use App\Filament\User\Resources\DocumentTypeResource\RelationManagers;
use App\Models\DocumentExtension;
use App\Models\DocumentType;
use App\Traits\SpatieAccess;
use Filament\Forms;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DocumentTypeResource extends Resource
{
    protected static ?string $model = DocumentType::class;

    /**
     * @return string|null
     */
    public static function getSlug(): string
    {
        return 'document-types';
    }

//    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(3)
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name')
                                ->dehydrateStateUsing(fn(string $state) => ucwords(strtolower($state)))
                                ->required()
                                ->maxLength(255)->columnSpan(1),
                            TextInput::make('collection_name')
                                ->dehydrateStateUsing(fn(string $state) => strtolower($state))
                                ->required()
                                ->maxLength(255)->columnSpan(1),
                        ]),
                        TextInput::make('icon')->required()
                            ->maxLength(255)->columnSpan(1),
                        TextInput::make('menu_name')->required()
                            ->dehydrateStateUsing(fn(string $state) => ucwords(strtolower($state)))
                            ->maxLength(255)->columnSpan(1),
                        TextInput::make('menu_color')->required()
                            ->maxLength(255)->columnSpan(1),

                        Grid::make(2)->schema([

                            Select::make('upload_file_type')
                                ->multiple()
                                ->options(DocumentExtension::all()->pluck('name', 'id'))
                                ->dehydrateStateUsing(function ($state)
                                {
                                    if (is_array($state)) $state = (implode(',', $state));

                                    return explode(",", preg_replace('/\s+/', '', $state));
                                }),

                            TextInput::make('upload_file_hint')->required()
                                ->maxLength(255)->columnSpan(1),
                        ]),

                        Textarea::make('description')
                            ->rows(5)
                            ->cols(5)
                            ->maxLength(255)->columnSpan(3),
                    ])


            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Split::make([
                    IconColumn::make('icon')
                        ->size('lg')
                        ->boolean()
                        ->trueIcon(fn(Model $record) => $record->icon)
                        ->falseIcon('heroicon-o-x-circle')
                        ->grow(false),
                    Stack::make([
                        TextColumn::make('name')
                            ->formatStateUsing(fn(Model $record)
                            : string => $record->name . ' (' . $record->collection_name . ')')
                            ->description(fn(Model $record) => $record->description),
                    ]),
                ])

            ])
            ->filters([
                //
            ])
            ->actions([
                ActionGroup::make([
                    Tables\Actions\ViewAction::make()->label('View Document'),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ])
            ])
            ->bulkActions([
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageDocumentTypes::route('/'),
        ];
    }
}
