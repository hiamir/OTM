<?php

namespace App\Filament\User\Resources\ManuscriptProgressSchemaResource\RelationManagers;

use App\Models\ManuscriptProgressTypeCategoryGroup;
use App\Traits\Data;
use Closure;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Actions\AttachAction;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CategoryGroupRelationManager extends RelationManager
{
    protected static string $relationship = 'category_group';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('manuscript_progress_type_category_group_id')
                    ->label('Category Group')
                    ->placeholder('Select Group')
                    ->required()
                    ->options(function($record,$context){
                        $schema=$this->getOwnerRecord();
                      $selected=($schema->category_group()->get()->pluck('pivot')->pluck('manuscript_progress_type_category_group_id')->toArray());
                     if   ($context==='edit'){
                        $item[0]= $record->manuscript_progress_type_category_group_id;
                        $selected=(array_diff($item,$selected));
                     }
                      return  ManuscriptProgressTypeCategoryGroup::whereNotIn('id',$selected)->get()->sortBy('order')->pluck('name', 'id')->toArray();
                    })->columnSpanFull(),
                TextInput::make('order')
                    ->integer()
                    ->required()
                    ->rules([
                        fn (Get $get): Closure => function (string $attribute, $value, Closure $fail) use ($get) {
                            $schema=$this->getOwnerRecord();
                            $selectedOrder=($schema->category_group()->get()->pluck('pivot')->pluck('order')->toArray());
                            return ($schema->category_group()->get()->pluck('pivot'));
                            if ($get('other_field') === 'foo' && $value !== 'bar') {
                                $fail("The {$attribute} is invalid.");
                            }
                        },
                    ])
                    ->minValue(1)->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Category Group'),
                Tables\Columns\TextColumn::make('pivot.order')->label('Order')
            ])
            ->filters([
                //
            ])
            ->headerActions([
//                AttachAction::make()
//                    ->form(fn (AttachAction $action): array => [
//                        Select::make('manuscript_progress_type_category_group_id')
//                            ->label('Category Group')
//                            ->placeholder('Select Group')
//                            ->required()
//                            ->options(function($record,$context){
//                                $schema=$this->getOwnerRecord();
//                                $selected=($schema->category_group()->get()->pluck('pivot')->pluck('manuscript_progress_type_category_group_id')->toArray());
//                                if   ($context==='edit'){
//                                    $item[0]= $record->manuscript_progress_type_category_group_id;
//                                    $selected=(array_diff($item,$selected));
//                                }
//                                return  ManuscriptProgressTypeCategoryGroup::whereNotIn('id',$selected)->get()->sortBy('order')->pluck('name', 'id')->toArray();
//                            }),
//                        Forms\components\TextInput::make('order')->integer()->minValue(1)->required(),
//                    ])
////                    ->preloadRecordSelect()
                Tables\Actions\CreateAction::make()->action(function($data){
                    $schema=$this->getOwnerRecord();
                    ($schema->category_group()->attach($data['manuscript_progress_type_category_group_id'], ['order' => strval($data['order'])]));
                })

            ])
            ->actions([
                Tables\Actions\DetachAction::make(),
//                Tables\Actions\EditAction::make()->action(function($record,$data){
//                    $schema=$this->getOwnerRecord();
//                    dd($data);
//                    ($schema->category_group()->sync($data['manuscript_progress_type_category_group_id'], ['order' => strval($data['order'])]));
//                }),
//                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

}
