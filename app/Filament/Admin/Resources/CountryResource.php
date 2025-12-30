<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Actions\SubAction;
use App\Filament\Admin\Resources\CountryResource\Pages;
use App\Filament\Admin\Resources\CountryResource\RelationManagers;
use App\Models\Country;
use App\Tables\Columns\Emoji;
use App\Traits\Data;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\Colors\Color;
use Filament\Tables;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;

class CountryResource extends Resource
{
    protected static ?string $model = Country::class;

//    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('iso2')
                    ->required()
                    ->maxLength(45),
                Forms\Components\TextInput::make('iso3')
                    ->required()
                    ->maxLength(45),
                Forms\Components\TextInput::make('numeric_code')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('phone_code')
                    ->tel()
                    ->required()
                    ->maxLength(45),
                Forms\Components\TextInput::make('capital')
                    ->maxLength(45),
                Forms\Components\TextInput::make('currency')
                    ->required()
                    ->maxLength(45),
                Forms\Components\TextInput::make('currency_name')
                    ->required()
                    ->maxLength(45),
                Forms\Components\TextInput::make('currency_symbol')
                    ->required()
                    ->maxLength(45),
                Forms\Components\TextInput::make('tid')
                    ->required()
                    ->maxLength(45),
                Forms\Components\TextInput::make('native')
                    ->required()
                    ->maxLength(65),
                Forms\Components\TextInput::make('region')
                    ->maxLength(45),
                Forms\Components\TextInput::make('subregion')
                    ->maxLength(45),
                Forms\Components\TextInput::make('timezones')
                    ->required(),
                Forms\Components\TextInput::make('translations')
                    ->required(),
                Forms\Components\TextInput::make('latitude')
                    ->required()
                    ->maxLength(45),
                Forms\Components\TextInput::make('longitude')
                    ->required()
                    ->maxLength(45),
                Forms\Components\TextInput::make('emoji')
                    ->required(),
                Forms\Components\TextInput::make('emojiU')
                    ->required()
                    ->maxLength(45),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\Layout\Stack::make([
                    split::make([
                        Emoji::make('emoji')->grow(false),
                        TextColumn::make('name')->size('xl')->formatStateUsing(function (Model $record) {
                            return $record->name . ' (' . $record->iso2 . ', ' . $record->iso3 . ')';
                        })
                            ->extraAttributes(['class' => ''])
                            ->description(function (Model $record) {
                                return new HtmlString('
                                  <table class="table-fixed">

                                          <tbody class="dark:text-gray-400 text-gray-700">
                                           <tr class="text-sm">
                                              <td class="font-medium whitespace-nowrap w-10">Capital:</td>
                                              <td class="italic">' . $record->capital . '</td>
                                            </tr>
                                            <tr class="text-sm">
                                              <td class="font-medium whitespace-nowrap">Region:</td>
                                              <td class="italic">' . $record->region . ' (' . $record->subregion . ')</td>
                                            </tr>
                                            <tr class="text-sm">
                                              <td class="font-medium whitespace-nowrap">Native:</td>
                                              <td class="italic">' . $record->native . '</td>
                                            </tr>
                                            <tr class="text-sm">
                                              <td class="font-medium whitespace-nowrap">Currency:&nbsp&nbsp&nbsp&nbsp </td>
                                              <td class="italic"><span>' . $record->currency_symbol . ' - ' . $record->currency_name . ' (' . $record->currency . ')</span></td>
                                            </tr>
                                            <tr class="text-sm">
                                              <td class="font-medium whitespace-nowrap">Phone Code:&nbsp&nbsp&nbsp&nbsp</td>
                                              <td class="italic">' . $record->numeric_code . ' (' . $record->phone_code . ')</td>
                                            </tr>
                                          </tbody>
                                        </table>


                                  ');
                            })->searchable(['name', 'capital', 'currency_name', 'phone_code']),
                    ])

                ])
            ])
            ->filters([
                //
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
//                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->actions([
                SubAction::make('States')->run(fn($record): string => Data::CountryUrl('states', $record)),

                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ])
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCountries::route('/'),
            'view' => Pages\ViewCountry::route('/{record}/view'),
            'create' => Pages\CreateCountry::route('/create'),
            'edit' => Pages\EditCountry::route('/{record}/edit'),
        ];
    }
}
