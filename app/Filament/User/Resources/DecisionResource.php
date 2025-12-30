<?php

namespace App\Filament\User\Resources;

use App\Filament\User\Resources\DecisionResource\Pages;
use App\Filament\User\Resources\DecisionResource\RelationManagers;
use App\Models\Decision;
use App\Models\Heroicon;
use App\Models\ManuscriptType;
use App\Traits\Eloquent;
use App\Traits\Helper;
use BladeUI\Icons\Exceptions\SvgNotFound;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class DecisionResource extends Resource
{
    protected static ?string $model = Decision::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make([
                    TextInput::make('name')->required()->afterStateUpdated(fn(Set $set, $state) => $set('slug', Str::slug($state)))->maxLength(45)->debounce(500),
                    TextInput::make('slug')->required()->maxLength(45)->readOnly(),
                    TextInput::make('past_tense')->required()->maxLength(45),
                    Forms\Components\Select::make('heroicon_id')
                        ->allowHtml()
                        ->preload()
                        ->optionsLimit(300)
                        ->searchable()
                        ->options(Helper::heroicons(true))
                ])->columnSpanFull()

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\Layout\Split::make([
                    IconColumn::make('heroicon_id')

                        ->size('xl')
                        ->label('Icon')
                        ->icon(fn($state): string => (Eloquent::get_solid_heroIcon_from_id($state)))
                        ->alignCenter()->grow(false),
                    Tables\Columns\TextColumn::make('name')
                        ->formatStateUsing(fn($state, $record) => $state . ' (' . $record->past_tense . ')')
                        ->description(fn($record) => '(' . $record->slug . ')')
                ])

            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make()
                        ->mutateFormDataUsing(function ($data) {
                            $data['name'] = ucwords(strtolower($data['name']));
                            $data['past_tense'] = ucwords(strtolower($data['past_tense']));
                            return $data;
                        })
                        ->modalWidth('md')
                        ->closeModalByClickingAway(false),
                    Tables\Actions\DeleteAction::make(),
                ])

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
//                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageDecisions::route('/'),
        ];
    }
}
