<?php

namespace App\Filament\User\Resources;

use App\Filament\User\Resources\JournalResource\Pages;
use App\Filament\User\Resources\JournalResource\RelationManagers\BooksRelationManager;
use App\Filament\User\Resources\JournalResource\RelationManagers\IssuesRelationManager;
use App\Filament\User\Resources\JournalResource\RelationManagers\TeamsRelationManager;
use App\Models\Journal;
use App\Models\User;
use App\Traits\SpatieAccess;
use Filament\Actions\Action;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\Layout\Grid;
use Filament\Tables\Columns\Layout\Panel;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\HtmlString;

class JournalResource extends Resource
{
    protected static ?string $model = Journal::class;

//    public static function can(string $action, ?Model $record = null): bool
//    {
//        return SpatieAccess::Permission('can-access Journal');
//    }
//    public function mount(): void
//    {
//        $this->form->fill();
//    }

    public static function getNavigationLabel(): string

    {
     return   ( Parent::getModel()::all()->count() > 0) ?  Parent::getModel()::first()->name : 'Journal';
    }


//    protected static ?string $navigationIcon = 'heroicon-o-collection';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make()
                    ->schema([
                        TextInput::make('name')
                            ->dehydrateStateUsing(fn(string $state) => ucwords(strtolower($state)))
                            ->required()
                            ->maxLength(45),
                        TextInput::make('abbreviation')
                            ->dehydrateStateUsing(fn(string $state) => (strtoupper($state)))
                            ->required()
                            ->maxLength(45),
//                        TextInput::make('user_id')
//                            ->label('Owner Email')
//                            ->email()
////                            ->unique('users','email')
//                            ->required()
                        Select::make('user_id')->label('Owner')
                            ->disabled(fn() => !Auth::user()->hasRole('Super User'))
                            ->searchable()
                            ->required()
                            ->placeholder(function(){
                                return (User::role('Owner')->get()->count() > 0)?'Select owner':'No owner available';
                            })
                            ->options(function () {
                                return (User::role('Owner')->get()->pluck('full_name', 'id'));
                            })
                            ->preload()
//                            ->getSearchResultsUsing(fn(string $search) => User::where('first_name', 'like', "%{$search}%")->orWhere('last_name', 'like', "%{$search}%")->limit(50)->pluck('first_name', 'id'))
//                            ->getOptionLabelUsing(fn($value): ?string => User::find($value)?->name),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->contentGrid([
                'md' => 1,
                'xl' => 1,
            ])
            ->paginated(false)
            ->columns([
                Grid::make([
                    'lg' => 1,
                    '2xl' => 1,
                ])
                    ->schema([
                        Split::make([
                            Tables\Columns\TextColumn::make('name')->size('lg')->weight('bold')->grow(false)->color('primary'),
                            Tables\Columns\TextColumn::make('abbreviation')->alignRight(),

                        ])->columnSpan(['sm' => 'full',]),
                        Tables\Columns\TextColumn::make('owner.full_name')->size('sm')
                            ->formatStateUsing(function($state){
                                return new HtmlString('<div class="mb-2">'.$state.' (Owner)</div>');
                            })
                            ->tooltip(fn(Model $record): string => "Email: {$record->owner->email}"),
//                        Split::make([
//                            Tables\Columns\TextColumn::make('created_at')->since()->description('Created on')
//                                ->date()->size('sm'),
//                            Tables\Columns\TextColumn::make('updated_at')->since()->description('Updated on')
//                                ->date()->size('sm')->alignRight(),
//                        ])->columnSpan(['sm' => 'full',]),

                        Panel::make([
                            Stack::make([
                                TextColumn::make('teams.name')->badge()->description(function(){
                                    return new HtmlString('<div class="font-medium uppercase text-xs text-gray-500">Teams</div>');
                                }, position: 'above')
                            ]),
                        ]),

//                        Panel::make([
//                            Stack::make([
//                                TextColumn::make('books.name')->badge()->description(function(){
//                                    return new HtmlString('<div class="font-medium uppercase text-xs text-gray-500">Books</div>');
//                                }, position: 'above')
//                            ])
//                        ])->extraAttributes(['class'=>'mt-3']),


                    ])
                    ->columnSpanFull(),


            ])->recordUrl(null)
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make()->size('sm'),
                Tables\Actions\ViewAction::make(),


            ])
            ->bulkActions([
//                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            TeamsRelationManager::class,
            IssuesRelationManager::class,
            BooksRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJournals::route('/'),
            'create' => Pages\CreateJournal::route('/create'),
            'edit' => Pages\EditJournal::route('/{record}/edit'),
            'view' => Pages\ViewJournal::route('/{record}'),
        ];
    }

    protected function getTableContentGrid(): ?array
    {
        return [
            'md' => 2,
            'xl' => 3,
        ];
    }
}
