<?php

namespace App\Filament\User\Resources;

use App\Filament\User\Resources\WebsiteAccessPolicyResource\Pages;
use App\Filament\User\Resources\WebsiteAccessPolicyResource\RelationManagers;
use App\Models\WebsiteAccessPolicy;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\Layout\Panel;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Guava\FilamentModalRelationManagers\Actions\Table\RelationManagerAction;

class WebsiteAccessPolicyResource extends Resource
{
    protected static ?string $model = WebsiteAccessPolicy::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->columnSpanFull()
                    ->maxLength(255),
                Forms\Components\Textarea::make('description')
                    ->required()
                    ->rows(5)
                    ->columnSpanFull(),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Split::make([
                    Tables\Columns\TextColumn::make('name')
                        ->weight('bold')
                        ->searchable()
                        ->grow(),
                ]),
                Panel::make([
                    Stack::make([
                        Tables\Columns\TextColumn::make('description'),

                        Stack::make(fn ($record) =>
                        $record && $record->policy_type ?
                            $record->policy_type->map(fn ($policyType) => [
                                TextColumn::make('name')
                                    ->label('Policy Name: ' . $policyType->name)
                                    ->formatStateUsing(fn() => $policyType->name)
                                    ->extraAttributes(['class'=>'mt-3'])
                                    ->weight('bold'),
                                TextColumn::make('description')
                                    ->formatStateUsing(fn() => $policyType->description)
                                    ->label('Description: ' . $policyType->description),
                            ])->flatten()->toArray()
                            : []
                        )->hidden(fn($record) => !$record || !$record->policy_type)
                            ->extraAttributes(['class' => 'policy-type-stack']),
                    ]),
                ])
                    ->collapsible(),
            ])
            ->filters([
                //
            ])
            ->actions([

                Tables\Actions\ActionGroup::make([
                    RelationManagerAction::make('policy_type')
                        ->label('Policy types')
                        ->icon('heroicon-s-swatch')
                        ->relationManager(RelationManagers\PolicyTypeRelationManager::make()),
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make()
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
            'index' => Pages\ManageWebsiteAccessPolicies::route('/'),
        ];
    }
}
