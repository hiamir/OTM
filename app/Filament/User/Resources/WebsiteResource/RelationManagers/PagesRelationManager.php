<?php

namespace App\Filament\User\Resources\WebsiteResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Guava\FilamentModalRelationManagers\Concerns\CanBeEmbeddedInModals;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class PagesRelationManager extends RelationManager
{
    use CanBeEmbeddedInModals;

    protected static string $relationship = 'pages';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make([
                    TextInput::make('slug')
                        ->label('Slug')
                        ->required()
                        ->live()
                        ->alphaDash()
                        ->minLength(3)
                        ->maxLength(50)
                        ->placeholder('Enter a unique slug')
                        ->unique(ignoreRecord: true)
                        ->maxLength(255)
                ])->columnSpanFull()

            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('slug')
            ->columns([
                Tables\Columns\TextColumn::make('slug'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->mutateFormDataUsing(function($data){
                        $data['slug']=Str::slug($data['slug']);
                        return $data;
                    })
                    ->modalWidth('lg')
                    ->closeModalByClickingAway(false),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->modalWidth('lg')
                    ->mutateFormDataUsing(function($data){
                        $data['slug']=Str::slug($data['slug']);
                        return $data;
                    })
                    ->closeModalByClickingAway(false),
                Tables\Actions\DeleteAction::make()->modalWidth('lg')->closeModalByClickingAway(false),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
