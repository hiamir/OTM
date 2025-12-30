<?php

namespace App\Filament\User\Resources;

use App\Filament\User\Resources\ManuscriptAbstractSubHeadingResource;
use App\Filament\User\Resources\ManuscriptTypeResource\Pages;
use App\Filament\User\Resources\ManuscriptTypeResource\RelationManagers;
use App\Models\DocumentType;
use App\Models\ManuscriptType;
use App\Traits\SpatieAccess;
use Filament\Forms;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\Colors\Color;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Layout\Panel;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ManuscriptTypeResource extends Resource
{
    protected static ?string $model = ManuscriptType::class;




//    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make([
                    TextInput::make('name')
                        ->required()
                        ->dehydrateStateUsing(fn(string $state) => ucwords(strtolower($state)))
                        ->maxLength(45),

                    TextInput::make('prefix')
                        ->required()
                        ->dehydrateStateUsing(fn(string $state) => strtoupper($state))
                        ->maxLength(20),

                    RichEditor::make('description')
                        ->toolbarButtons([
                            'attachFiles',
                            'blockquote',
                            'bold',
                            'bulletList',
                            'codeBlock',
                            'h2',
                            'h3',
                            'italic',
                            'link',
                            'orderedList',
                            'redo',
                            'strike',
                            'underline',
                            'undo',
                        ]),

                    TextInput::make('heroicon'),
                    Checkbox::make('is_abstract')->label('Abstract required'),
                ])->columnSpanFull()

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Split::make([
                    IconColumn::make('id')
                        ->size('lg')
                        ->boolean()
                        ->trueIcon(fn(Model $record) => $record->heroicon)
                        ->falseIcon('heroicon-o-x-circle')
                        ->grow(false),
                    TextColumn::make('name')
                        ->formatStateUsing(fn(Model $record): string => $record->name . ' (' . $record->prefix . ')')
                        ->sortable()->searchable(),
                ]),
                Panel::make([
                    TextColumn::make('description')->html()->default(fn($state) => ($state === null) ? 'No Abstract Available' : $state),
                ])->collapsible()
            ])
            ->filters([
                //
            ])
            ->actions([

//                Action::make('View Sub-Headings')
//                    ->label(fn(Model $record) => 'Abstract Sub-Headings (' . count($record->abstract_sub_headings->pluck('name')
//                            ->toArray()) . ')')
//                    ->button()
//                    ->color(fn(Model $record) => (count($record->abstract_sub_headings->pluck('name')->toArray()) === 0)
//                        ? Color::Gray
//                        : 'primary')
//                    ->icon('heroicon-s-bars-4')
//                    ->url(fn($record): string => ManuscriptAbstractSubHeadingResource::getUrl('sub_headings', ['record' => $record])),

                Tables\Actions\ActionGroup::make([
                    Tables\Actions\Action::make('Required Documents')
                        ->label(fn(Model $record) => 'Required Documents (' . count($record->document_types->pluck('name')
                                ->toArray()) . ')')
                        ->icon('heroicon-o-document')
                        ->color('white')
                        ->form(fn(Model $record) => self::document_types_form(record: $record))
                        ->closeModalByClickingAway(false)
                        ->modalSubmitActionLabel('Yes, update Manuscript Type')
                        ->badgeColor('primary')
                        ->action(function (Model $record, array $data)
                        {
                            $record->document_types()->sync($data['document_types']);
                        }),
                    Action::make('View Sub-Headings')
//                              ->disabled(fn($record) => count($record->abstract_sub_headings->pluck('name')
//                                                                                            ->toArray()) === 0)
                            ->size('sm')
                        ->label(fn(Model $record) => 'Abstract headings (' . count($record->abstract_sub_headings->pluck('name')
                                ->toArray()) . ')')
                        ->color(fn(Model $record)=>(count($record->abstract_sub_headings->pluck('name')->toArray()) === 0)
                            ? 'secondary'
                            : 'white')
                        ->icon('heroicon-s-bars-3')
                        ->url(fn($record)
                        : string => ManuscriptAbstractSubHeadingResource::getUrl('sub_headings', ['record' => $record])),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function document_types_form($record)
    {
        return [
            Select::make('document_types')->reactive()
                ->default(json_decode($record->with('document_types')->where('id', $record->id)
                    ->first()->document_types->pluck('id')))
                ->multiple()
                ->options(DocumentType::all()->pluck('name', 'id'))
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageManuscriptTypes::route('/'),
        ];
    }
}
