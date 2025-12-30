<?php
namespace App\Filament\User\Resources\WebsiteResource\RelationManagers;

use App\Models\WebsiteMainMenuHasSubMenu;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Table;
use Guava\FilamentModalRelationManagers\Concerns\CanBeEmbeddedInModals;
use Illuminate\Support\HtmlString;

class SubMenuRelationManager extends RelationManager
{
    use CanBeEmbeddedInModals;

    protected static string $relationship = 'submenus';

    public function form(Form $form): Form
    {


        return $form
            ->schema([
                TextInput::make('name')
                    ->required()

                    ->maxLength(255)->columnSpanFull(),
                Forms\Components\Textarea::make('description')
                    ->required()
                    ->rows(5)
                    ->columnSpanFull()->columnSpanFull(),
                TextInput::make('icon')
                    ->required()->columnSpanFull(),
                TextInput::make('link')
                    ->url()
                    ->required()->columnSpanFull(),
                TextInput::make('submenu_order')
                    ->numeric()
                    ->minValue(1)
                    ->default(function () {
                        $lastOrder = WebsiteMainMenuHasSubMenu::max('submenu_order');
                        return $lastOrder ? $lastOrder + 1 : 1;
                    })->columnSpanFull(),
                Toggle::make('is_active')
                    ->default(true)->columnSpanFull(),


            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                IconColumn::make('icon')->icon(fn($record)=>'heroicon-o-'.$record->icon),
                Tables\Columns\TextColumn::make('name')->grow(false),
                Tables\Columns\TextColumn::make('link')->alignCenter(),
                Tables\Columns\TextColumn::make('submenu_order')->alignCenter(),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->closeModalByClickingAway(false)
                    ->mutateFormDataUsing(function ($data) {
                        $data['name'] = ucwords($data['name']);
                        return $data;
                    })
                    ->modalWidth('2xl')
                    ->label('New Submenu'),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make()
                        ->modalWidth('2xl')
                        ->closeModalByClickingAway(false)
                        ->mutateFormDataUsing(function ($data) {
                            $data['name'] = ucwords($data['name']);
                            return $data;
                        }),
                    Tables\Actions\DeleteAction::make()->closeModalByClickingAway(false),
                ])

            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ])->emptyStateHeading('No entries yet')  // Custom heading
            ->emptyStateDescription('Create your first entry to get started')  // Custom description
            ->emptyStateIcon('heroicon-o-x-mark');
    }
}
