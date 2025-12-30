<?php

namespace App\Filament\User\Resources;

use App\Filament\User\Resources\ManuscriptProgressSchemaHasCategoryGroupResource\Pages;
use App\Filament\User\Resources\ManuscriptProgressSchemaHasCategoryGroupResource\RelationManagers;
use App\Models\ManuscriptProgressSchemaHasCategoryGroup;
use App\Models\ManuscriptProgressTypeCategoryGroup;
use App\Traits\Data;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ManuscriptProgressSchemaHasCategoryGroupResource extends Resource
{
    protected static ?string $model = ManuscriptProgressSchemaHasCategoryGroup::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make([
                    Forms\Components\Select::make('manuscript_progress_type_category_group_id')
                        ->required()
                        ->label('Phase')
                        ->placeholder(fn($record, $context) => (count(self::schemaCategoryGroup($record, $context))===0)?'No phases available':'')
                        ->hint(fn($record, $context) => (count(self::schemaCategoryGroup($record, $context))===0)?'No phases available':'')
                        ->disabled(fn($record, $context) => count(self::schemaCategoryGroup($record, $context))===0)
                        ->options(fn($record, $context) => (self::schemaCategoryGroup($record, $context))),


                    TextInput::make('order')
                        ->integer()
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->minValue(1)
                ])->columnSpanFull()

            ]);
    }

    public static function schemaCategoryGroup($record, $context = null)
    {

            $alreadySelected = ManuscriptProgressSchemaHasCategoryGroup::where('manuscript_progress_schema_id', Data::getParameter('schemaID'))->pluck('manuscript_progress_type_category_group_id')->toArray();
            if ($context === 'edit') {

                return ManuscriptProgressTypeCategoryGroup::where('id', $record->manuscript_progress_type_category_group_id)->pluck('name', 'id')->toArray();
                    } else {

                return ManuscriptProgressTypeCategoryGroup::whereNotIn('id', $alreadySelected)->pluck('name', 'id')->toArray();
            }

    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('phase.name')->label('Phase'),
                Tables\Columns\TextColumn::make('order')
            ])->defaultSort('order', 'asc')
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
            'index' => Pages\ManageManuscriptProgressSchemaHasCategoryGroups::route('/'),
            'phases' => Pages\ManageManuscriptProgressSchemaHasCategoryGroups::route('/{schemaID}'),
        ];
    }


    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('manuscript_progress_schema_id', Data::getParameter('schemaID'));
    }
}
