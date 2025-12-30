<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\HeroiconResource\Pages;
use App\Filament\Admin\Resources\HeroiconResource\RelationManagers;
use App\Models\Heroicon;
use App\Traits\Data;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Http\Request;

class HeroiconResource extends Resource
{
    public static $activeTab = 'solid';

    public int | string $perPage = 25;
    protected static ?string $model = Heroicon::class;
    protected static ?string $navigationParentItem = 'Hero';

//    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->unique()
                    ->required()
                    ->maxLength(255)->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\Layout\Split::make([
                    Stack::make([
                        IconColumn::make('icon_solid')
                            ->size('xl')
                            ->label('Solid')
                            ->icon(fn($state): string => $state)
                            ->alignCenter(),
                        IconColumn::make('icon_outline')
                            ->size('xl')
                            ->label('outline')
                            ->icon(fn($state): string => $state)
                            ->alignCenter(),
                        TextColumn::make('name')
                            ->extraAttributes(['class'=>'mt-3'])
                            ->size('xs')
                            ->alignCenter()
                            ->searchable(),
                    ])->columnSpanFull()->alignCenter(),
//


                ])


//                Tables\Columns\TextColumn::make('created_at')
//                    ->dateTime()
//                    ->sortable()
//                    ->toggleable(isToggledHiddenByDefault: true),
//                Tables\Columns\TextColumn::make('updated_at')
//                    ->dateTime()
//                    ->sortable()
//                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->contentGrid([
                'sm' => 3,
                'md' => 4,
                'xl' => 5,
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make()->modalWidth('md')
                        ->mutateFormDataUsing(function($data){
                            $data['icon_solid']='heroicon-s-'.$data['name'];
                            $data['icon_outline']='heroicon-o-'.$data['name'];
                            return $data;
                        }),
                    Tables\Actions\DeleteAction::make(),
                ])->icon('heroicon-s-ellipsis-horizontal')->extraAttributes(['style' => '.fi-ta-actions{ align:center }'])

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
            'index' => Pages\ManageHeroicons::route('/'),
        ];
    }
}
