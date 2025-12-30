<?php

    namespace App\Filament\User\Resources;

    use App\Filament\User\Resources\ManuscriptAbstractSubHeadingTypeResource\RelationManagers;
    use App\Filament\User\Resources\ManuscriptAbstractSubHeadingTypeResource\Pages\ManageManuscriptAbstractSubHeadingTypes;
    use App\Models\ManuscriptAbstractSubHeadingType;
    use App\Traits\Authorize;
    use App\Traits\Helper;
    use App\Traits\SpatieAccess;
    use Filament\Forms;
    use Filament\Forms\Components\Grid;

    use Filament\Forms\Form;
    use Filament\Resources\Resource;

    use Filament\Tables;
    use Filament\Tables\Actions\ActionGroup;
    use Filament\Tables\Actions\DeleteAction;
    use Filament\Tables\Actions\DeleteBulkAction;
    use Filament\Tables\Actions\EditAction;
    use Filament\Tables\Columns\TextColumn;
    use Filament\Tables\Table;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Support\Str;

    class ManuscriptAbstractSubHeadingTypeResource extends Resource
    {
        protected static ?string $model = ManuscriptAbstractSubHeadingType::class;

        protected static ?string $navigationLabel = 'Abstract Subheadings';

        protected static ?string $slug = 'manuscript-types/manuscript-abstract-sub-heading-types/';

        protected static ?int $navigationSort = 2;


        public static function form(Form $form): Form
        {
            return $form
                ->schema([
                    Grid::make(2)
                        ->schema([
                            Forms\Components\TextInput::make('name')->columnSpan(2)
                                                      ->required()
                                                      ->reactive()
                                                      ->afterStateUpdated(fn(string $state, callable $set) => $set('slug', Str::slug($state)))
                                                      ->dehydrateStateUsing(fn(string $state) => ucwords(strtolower($state)))
                                                      ->maxLength(45),
                            Forms\Components\TextInput::make('slug')->columnSpan(2)->readOnly()
                                                      ->required()
                                                      ->maxLength(45),
                        ])
                ]);
        }

        public static function table(Table $table): Table
        {
            return $table
                ->columns([
                    Tables\Columns\TextColumn::make('name')->description(fn($record)=>$record->slug),
                    TextColumn::make('created_at')->since(),
                    TextColumn::make('updated_at')->since(),
                ])
                ->filters([
                    //
                ])
                ->actions([
                    ActionGroup::make([
                        EditAction::make()
                                  ->successNotification(fn(Model $record) => Helper::successNotification($record->name.' was updated!'))
                                  ->closeModalByClickingAway(false),
                        DeleteAction::make()
                                    ->successNotification(fn(Model $record) => Helper::dangerNotification($record->name.' was deleted!'))
                                    ->closeModalByClickingAway(false),
                    ])
                ])
                ->bulkActions([
                    DeleteBulkAction::make()
                                    ->authorize((Authorize::IsUserGuardFromUrlIsWeb(auth()->guard('web')
                                                                                          ->user()) && SpatieAccess::Permission(permissions: Config('authorize.user.manuscript_abstract_subheading.delete'))))
                                    ->closeModalByClickingAway(false),
                ]);
        }

        public static function getPages()
        : array
        {
            return [
                'index' =>ManageManuscriptAbstractSubHeadingTypes::route('/'),
                'abstract_heading_types'=>ManageManuscriptAbstractSubHeadingTypes::route('/{manuscript_type_id}'),
            ];
        }

        public static function getNavigationGroup()
        : ?string
        {
            return strval(__('navigation.journal_data_group_label'));
        }
    }
