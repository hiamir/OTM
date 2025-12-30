<?php

namespace App\Filament\User\Resources\WebsiteResource\RelationManagers;

use App\Models\WebsiteHasMainMenu;
use Filament\Actions\StaticAction;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\Layout\Panel;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Guava\FilamentModalRelationManagers\Actions\Table\RelationManagerAction;
use Guava\FilamentModalRelationManagers\Concerns\CanBeEmbeddedInModals;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\HtmlString;

class MainMenuRelationManager extends RelationManager
{
    use CanBeEmbeddedInModals;

    protected static string $relationship = 'mainMenu';

    public function form(Form $form): Form
    {


        return $form
            ->schema([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Select::make('type')
                    ->options([
                        'dropdown' => 'Dropdown',
                        'link' => 'Link',
                    ])
                    ->required()
                    ->live(onBlur: true)
                    ->reactive()
                    ->afterStateUpdated(function (Set $set, $state) {
                        if ($state === 'dropdown') {
                            $set('link', null);
                        }
                    }),
                TextInput::make('link')
                    ->url()
                    ->required(fn (Get $get): bool => ($get('type') === 'link') )
                    ->disabled(fn (Get $get) => $get('type') !== 'link'),
                TextInput::make('menu_order')
                    ->numeric()
                    ->minValue(1)
                    ->unique(
                        table: 'website_has_main_menus',
                        column: 'menu_order',
                        ignorable: fn ($record) => $record,
                    )
                    ->default(function () {
                        $lastOrder = WebsiteHasMainMenu::max('menu_order');
                        return $lastOrder ? $lastOrder + 1 : 1;
                    }),
                Toggle::make('show_in_right_panel')
                    ->default(false),
                Toggle::make('is_active')
                    ->default(true),
            ]);

    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\Layout\Split::make([
                    Tables\Columns\Layout\Stack::make([
//                        Tables\Columns\TextColumn::make('menu_order')->label('sort')->sortable()->alignLeft(),
                        Tables\Columns\TextColumn::make('name')
                            ->formatStateUsing(fn($record)=>new HtmlString("<div>$record->name <spam class='text-gray-500 italic'>($record->type)</spam></div>" ))
                            ->description(fn($record)=>$record->link)
                            ->grow(false),


//                        Tables\Columns\TextColumn::make('link')->default('NA')->alignLeft(),
                    ])

                ]),
                 Panel::make([
                     Stack::make([
                         TextColumn::make('submenus.name')
                             ->default('NA')
                             ->badge()
                             ->color(fn ($state) => $state ? 'primary' : 'success')
                             ->formatStateUsing(fn ($state) => "<i class='heroicon-o-menu mr-1'></i> {$state}")
                             ->html()
                             ->separator(','),
                     ]),
                 ])->collapsible()->collapsed(false),


            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->closeModalByClickingAway(false)
                    ->label('New main menu')
                ->mutateFormDataUsing(function($data){
                    $data['name']=ucwords($data['name']);
                    if($data['type']==='dropdown'){
                        $data['link']=null;
                    }
                    return $data;
                }),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    RelationManagerAction::make('Submenus')
                        ->authorize(auth()->user()->checkPermissionTo('can-access WebsiteMainMenuHasSubMenu'))
                        ->label('Submenus')
                        ->icon('heroicon-s-bars-3-center-left')
                        ->modalHeading(fn($record)=>'Manager submenus for '.$record->name)
                        ->relationManager(SubMenuRelationManager::class)
                        ->modalSubmitAction(function (StaticAction $action) {
                            return $action->visible(fn(): bool => false);
                        })
                        ->modalCancelAction(function (StaticAction $action) {
                            return $action->visible(fn(): bool => false);
                        }),
                    Tables\Actions\ViewAction::make()->closeModalByClickingAway(false),
                    Tables\Actions\EditAction::make()
                        ->closeModalByClickingAway(false)
                        ->mutateFormDataUsing(function ($data) {
                            $data['name'] = ucwords($data['name']);
                            if ($data['type'] === 'dropdown') {
                                $data['link'] = null;
                            }
                            return $data;
                        }),
                Tables\Actions\DeleteAction::make()->closeModalByClickingAway(false),
                ])
            ])
            ->emptyStateHeading('No entries yet')  // Custom heading
            ->emptyStateDescription('Create your first entry to get started')  // Custom description
            ->emptyStateIcon('heroicon-o-x-mark')
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
