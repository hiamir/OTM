<?php

namespace App\Filament\User\Resources;

use App\Filament\User\Resources\ManuscriptProgressTypeResource\Pages;
use App\Filament\User\Resources\ManuscriptProgressTypeResource\RelationManagers;
use App\Models\HeroIcon;
use App\Models\ManuscriptProgressType;
use App\Models\ManuscriptProgressTypeCategory;
use App\Traits\Data;
use App\Traits\SpatieAccess;
use Filament\Forms;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ManuscriptProgressTypeResource extends Resource
{
    protected static ?string $model = ManuscriptProgressType::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';


    public static function form(Form $form): Form
    {
        return $form
        ->schema([

            Fieldset::make('Category')->schema([
                Radio::make('manuscript_progress_type_category_id')->hiddenLabel()->required()
                    ->options(ManuscriptProgressTypeCategory::all()->pluck('name', 'id')->toArray())
                    ->descriptions(ManuscriptProgressTypeCategory::all()->pluck('description', 'id')
                        ->toArray())->columnSpanFull()->visible(ManuscriptProgressTypeCategory::all()->count()>0),
                Placeholder::make('No Manuscript progress type category available')->hintColor('danger')->visible(ManuscriptProgressTypeCategory::all()->count()===0),
            ])->columnSpanFull(),

            TextInput::make('name')
                ->required()
                ->maxLength(255)->columnSpanFull(),
            Textarea::make('description')->columnSpanFull()

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
//                Tables\Columns\TextColumn::make('id'),

                TextColumn::make('name')
                    ->description(fn($record)=>$record->description),
                TextColumn::make('manuscript_progress_type_category_id')
                    ->badge()
                    ->label('Category')
                    ->formatStateUsing(fn($state)=>ManuscriptProgressTypeCategory::find($state)->name)
                    ->size('md')->alignRight(),
//                    ->enum(ManuscriptProgressTypeCategory::all()->pluck('name', 'id')->toArray())->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([

                Action::make('View Labels')
                    ->color('success')
                    ->icon('heroicon-s-bars-3')
                    ->url(function ($record)
                    : string
                    {
                        return Data::LabelsUrl('labels', $record);
                    }),

                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make(),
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
            'index' => Pages\ManageManuscriptProgressTypes::route('/'),
        ];
    }
}
