<?php

namespace App\Filament\User\Resources;

use App\Filament\User\Resources\DocumentExtensionResource\Pages;
use App\Filament\User\Resources\DocumentExtensionResource\RelationManagers;
use App\Models\DocumentExtension;
use App\Traits\HasFormComponent;
use App\Traits\SpatieAccess;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\Colors\Color;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DocumentExtensionResource extends Resource
{
    protected static ?string $model = DocumentExtension::class;




    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make([
                    Forms\Components\TextInput::make('name')

                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('format')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('extension')
                        ->required()
                        ->maxLength(255),
                ])->columnSpanFull()

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\Layout\Split::make([
                    Tables\Columns\Layout\Stack::make([
                        Tables\Columns\TextColumn::make('name')
                            ->formatStateUsing(fn($record)=>$record->name.' ('.$record->extension.')')
                            ->weight('bold'),
                        Tables\Columns\TextColumn::make('format')->size('sm')->color(Color::Slate),
                    ]),


                ])




            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make()->modalWidth('md')->closeModalByClickingAway(false),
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
            'index' => Pages\ManageDocumentExtensions::route('/'),
        ];
    }
}
