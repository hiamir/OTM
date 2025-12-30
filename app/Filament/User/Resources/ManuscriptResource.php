<?php

namespace App\Filament\User\Resources;

use App\Filament\User\Resources\ManuscriptResource\Pages;
use App\Filament\User\Resources\ManuscriptResource\RelationManagers;
use App\Forms\Components\Wizard;
use App\Forms\Components\Wizard\Step;
use App\Models\City;
use App\Models\Country;
use App\Models\Honorific;
use App\Models\Journal;
use App\Models\Manuscript;
use App\Models\ManuscriptAbstractSubHeadingType;
use App\Models\ManuscriptType;
use App\Models\Organization;
use App\Models\State;
use App\Traits\Eloquent;
use App\Traits\HasFormComponent;
use App\Traits\Helper;
use App\Traits\SpatieAccess;
use App\Traits\TableAction;
use Filament\Forms;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ViewField;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Support\Exceptions\Halt;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Panel;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\HtmlString;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class ManuscriptResource extends Resource
{
    protected static ?string $model = Manuscript::class;

    protected static ?string $slug = 'manuscripts';

    protected static $manuscriptType = null;



//    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('New Manuscript')
                    ->description('Submit manuscript to Oman Medical Journal')
                    ->schema([
                        Section::make('Journal Error')->icon('heroicon-m-exclamation-circle')->schema([Placeholder::make('journal')->hiddenLabel()->content('No Journal available, please contact administrator')])
                            ->visible(fn() => Journal::all()->count() === 0),
                        Wizard::make([
                            Step::make('Type')
                                ->description(fn() => (Session::get('manuscript_type') !== null) ? Session::get('manuscript_type')->name : 'Choose your type of manuscript')
                                ->label('Manuscript Type')
                                ->afterStateUpdated(function (Get $get) {
                                    $manuscriptType = ManuscriptType::with('abstract_sub_headings')
                                        ->where('id', $get('manuscript_type_id'))->first();
                                    Session::put('abstract_sub_headings', ($manuscriptType !== null) ? ($manuscriptType->abstract_sub_headings->pluck('manuscript_abstract_sub_heading_id')->toArray()) : []);
                                })
                                ->schema([
                                    Select::make('manuscript_type_id')
                                        ->live()
                                        ->required()
                                        ->afterStateUpdated(fn($state) => Session::put('manuscript_type', ManuscriptType::find($state)))
                                        ->label('Manuscript Type')
                                        ->options(fn() => ManuscriptType::all()->pluck('name', 'id')),

                                    Section::make([
                                        Placeholder::make('description')
                                            ->hiddenLabel()
                                            ->content(fn(Get $get) => new HtmlString('<div class="text-xl mb-2">Description</div>' . ManuscriptType::where('id', $get('manuscript_type_id'))->first()->description))
                                    ])->visible(fn(Get $get) => $get('manuscript_type_id') !== null)

                                ]),

                            Step::make('Title')
                                ->description(function (Get $get, Set $set) {
                                    if (Session::get('manuscript_type') === null || $get('title') === null || $get('title') === '') {
                                        $set('sub_title', '');
                                        return (Session::get('manuscript_type') !== null) ? 'Enter Title & Sub-title for ' . Session::get('manuscript_type')->name : '';
                                    }

                                    return ($get('sub_title') !== '') ? $get('title') . ' - ' . $get('sub_title') : $get('title');
                                })
                                ->schema([
                                    TextInput::make('title')->debounce(300)->afterStateUpdated(fn(Set $set, $state) => $set('title', preg_replace('/[\s]+/mu', ' ', ucfirst($state))))->required(),
                                    TextInput::make('sub_title')->debounce(300)->afterStateUpdated(fn(Set $set, $state) => $set('sub_title', preg_replace('/[\s]+/mu', ' ', ucfirst($state))))->disabled(fn(Get $get) => ($get('title') === null || $get('title') === '')),
                                ]),

                            Step::make('Authors')
                                ->description(fn(Get $get) => self::getDescription($get))
                                ->afterValidation(function ($state) {
//                                    $authors=\Safe\json_decode($state['authors'],true);
                                    $isPrimary = false;
                                    foreach ($state['authors'] as $author) {
                                        if ($author['is_primary']) {
                                            $isPrimary = true;
                                        }
                                    }
                                    if (!$isPrimary) {
                                        Helper::dangerNotification('At-least 1 primary email must be checked');
                                        throw new Halt();
                                    }
                                })
                                ->schema([
                                    Repeater::make('authors')
                                        ->itemLabel(function (array $state): string {

                                            $honorific = (Honorific::find($state['honorific_id']));
                                            $primary = ($state['is_primary'] ? '*' : '');
                                            $honorificAbbreviation = ($honorific) ? $honorific->abbreviation : '';
                                            if ($honorificAbbreviation !== '') {
                                                if ($state['first_name'] === '' && $state['last_name'] === '') {
                                                    return $primary . ' ' . $honorificAbbreviation;
                                                } elseif ($state['first_name'] !== '' && $state['last_name'] === '') {
                                                    return $primary . ' ' . $honorificAbbreviation . ' ' . $state['first_name'];
                                                } elseif ($state['first_name'] !== '' && $state['last_name'] !== '') {
                                                    return $primary . ' ' . $honorificAbbreviation . ' ' . $state['first_name'] . ' ' . $state['last_name'];
                                                }
                                            }
                                            return '';
//
                                        })
                                        ->schema([
                                            Section::make('General')
                                                ->schema([
                                                    Group::make([
                                                        TextInput::make('email')->hiddenLabel()->placeholder('Enter Email')->email(),
                                                        HasFormComponent::getHonorificFormComponent()->hiddenLabel(),
                                                        HasFormComponent::getFirstNameFormComponent()->hiddenLabel()->live(),
                                                        HasFormComponent::getLastNameFormComponent()->hiddenLabel()->live(),

                                                    ])
                                                        ->columns(['sm' => 1, 'xl' => 2, '2xl' => 4]),
                                                    Checkbox::make('is_primary')->label('primary')->reactive(),
                                                ]),


                                            Section::make('Speciality')
                                                ->schema([
                                                    Group::make([
                                                        HasFormComponent::selectDepartmentData()->hiddenLabel(),
                                                        HasFormComponent::getDepartmentDataSpecialityFormComponent()->hiddenLabel(),
                                                        HasFormComponent::getDepartmentDataSubSpecialityFormComponent()->hiddenLabel()
                                                    ])->columns(['sm' => 1, 'xl' => 3, '2xl' => 3]),
                                                ]),
                                            Checkbox::make('is_address')->label('Enter address manually')
                                                ->afterStateUpdated(function ($livewire, Get $get, Set $set, $state, $component) {
                                                    $statePath = explode('.', $component->getContainer()->getStatePath());
                                                    $authors = $get('../../authors')[$statePath[2]];
                                                    if ($state) {
                                                        $authors['university'] = null;
                                                        $authors['country'] = null;
                                                        $authors['state'] = null;
                                                        $authors['city'] = null;
                                                    } else {
                                                        $authors['organization_id'] = null;
                                                        $authors['country_id'] = null;
                                                        $authors['state_id'] = null;
                                                        $authors['city_id'] = null;
                                                    }
                                                    return $authors;

                                                })
                                                ->reactive(),
                                            Section::make('Address')
                                                ->schema([
                                                    Group::make([
                                                        HasFormComponent::getOrganizationFormComponent()->afterStateUpdated(function (Set $set, $state) {
                                                            $organization = Organization::find($state);
                                                            $set('country_id', $organization->country_id);
                                                            $set('state_id', $organization->state_id);
                                                            $set('city_id', $organization->city_id);
                                                        })->hiddenLabel(),
                                                        HasFormComponent::selectCountryFormComponent()
                                                            ->options(fn(Get $get) => ($get('organization_id') !== null) ? Country::where('id', Organization::find($get('organization_id'))->country_id)->pluck('name', 'id') : null)
                                                            ->required(fn(Get $get): bool => Country::where('id', Organization::find($get('organization_id')))->count() > 0)
                                                            ->hiddenLabel(),
                                                        HasFormComponent::selectStateFormComponent()
                                                            ->options(fn(Get $get) => ($get('country_id') !== null) ? State::where('id', Organization::find($get('organization_id'))->state_id)->pluck('name', 'id') : null)
                                                            ->required(fn(Get $get): bool => $get('organization_id') !== null && State::where('id', Organization::find($get('organization_id'))->state_id)->count() > 0)
                                                            ->hiddenLabel(),
                                                        HasFormComponent::selectCityFormComponent()
                                                            ->options(fn(Get $get) => ($get('state_id') !== null) ? City::where('id', Organization::find($get('organization_id'))->city_id)->pluck('name', 'id') : null)
                                                            ->required(fn(Get $get): bool => $get('organization_id') !== null && City::where('id', Organization::find($get('organization_id'))->city_id)->count() > 0)
                                                            ->hiddenLabel()
                                                    ])->visible(fn(Get $get) => $get('is_address') == false)->columns(['sm' => 1, 'xl' => 2, '2xl' => 4]),

                                                    Group::make([
                                                        HasFormComponent::textName('university')->hiddenLabel()->live()->placeholder('Enter University/Center')->required(),
                                                        HasFormComponent::textName('country')->hiddenLabel()->live()->placeholder('Enter Country')->required(),
                                                        HasFormComponent::textName('state')->hiddenLabel()->live()->placeholder('Enter State')->required(),
                                                        HasFormComponent::textName('city')->hiddenLabel()->live()->placeholder('Enter City')->required(false),
                                                    ])->visible(function (Set $set, Get $get) {
                                                        if ($get('is_address')) {
                                                            $set('organization_id', null);
                                                            $set('country_id', null);
                                                            $set('state_id', null);
                                                            $set('city_id', null);
                                                        }
                                                        return $get('is_address') == true;

                                                    })
                                                        ->hidden(function (Set $set, Get $get) {
                                                            if (!$get('is_address')) {
                                                                $set('university', '');
                                                                $set('country', '');
                                                                $set('state', '');
                                                                $set('city', '');
                                                            }
                                                        })
                                                        ->columns(['sm' => 1, 'xl' => 2, '2xl' => 4]),
                                                ])


                                        ])
                                        ->addActionLabel('Add another Author')
                                        ->minItems(1)
                                        ->collapsible(true)
                                        ->reorderableWithDragAndDrop(false)
//                                        ->grid(['sm' => 1, 'md' => 2, 'lg' => 3, 'xl' => 3])
                                ]),


                            Step::make('Abstract')
                                ->description(fn(Get $get) => self::getDescription($get))
                                ->schema(function (callable $get) {
                                    $schema = [];
//                                    $manuscriptType = ManuscriptType::with('abstract_sub_headings')
//                                        ->where('id', $get('manuscript_type_id'))->first();
//                                    $abstract_sub_headings = ($manuscriptType !== null) ? ($manuscriptType->abstract_sub_headings->pluck('manuscript_abstract_sub_heading_id')->toArray()) : [];

                                    $sub_headings = ManuscriptAbstractSubHeadingType::all();
                                    foreach ($sub_headings as $heading) {
                                        $schema[] =
                                            RichEditor::make($heading->id)
                                                ->required()
                                                ->visible(function (Get $get, $state) use ($heading) {
                                                    return in_array($heading->id, Session::get('abstract_sub_headings'));
                                                })
                                                ->label($heading->name)
                                                ->disableAllToolbarButtons()
                                                ->enableToolbarButtons([
                                                    'bold',
                                                    'italic',
                                                    'superscript'
                                                ]);
                                    }
                                    return [
                                        Repeater::make('abstract')
                                            ->hiddenLabel()
                                            ->schema(
                                                $schema
                                            )
                                            ->minItems(1)
                                            ->maxItems(1)
                                            ->reorderable(false)
                                            ->deletable(false)
                                            ->collapsible(true)
                                    ];
                                })
                                ->visible(fn() => count(Session::get('abstract_sub_headings')) > 0),



                            Step::make('Upload')
                                ->description(fn(Get $get) => self::getDescription($get))
                                ->schema(fn(Get $get) => self::files($get)),
                            Step::make('Finish')
                                ->description(fn(Get $get) => self::getDescription($get))
                                ->schema([
                                    // ...
                                ]),
                        ])->visible(fn() => Journal::all()->count() > 0)
                            ->afterStateHydrated(function () {
                                Session::put('manuscript_type', null);
                                Session::put('abstract_sub_headings', []);
                            })
                            ->submitAction(new HtmlString(Blade::render(<<<BLADE
                                <x-filament::button
                                    type="submit"
                                    size="sm"
                                >
                                    Submit
                                </x-filament::button>
                            BLADE
                            )))
                    ])
            ]);
    }

    protected static function getDescription($get): string
    {
        if ($get('title') !== null) {
            return ($get('sub_title') !== '') ? $get('title') . ' - ' . $get('sub_title') : $get('title');
        }
        return '';
    }

    public static function files($get): array
    {

        $actions = [];
        $manuscriptType = ManuscriptType::with('document_types')->where('id', $get('manuscript_type_id'))->first();
        if ($manuscriptType !== null) {
            foreach ($manuscriptType->document_types as $type) {
                $action = SpatieMediaLibraryFileUpload::make($type->name)
                    ->collection($type->collection_name)
                    ->acceptedFileTypes(Eloquent::get_all_mime_types_from_array_ids($type->upload_file_type))
                    ->downloadable(true)
                    ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file) use ($type): string {
                        return (string)str($file->getFilename())->prepend($type->collection_name . '-');
                    })
                    ->required()
                    ->hint($type->upload_file_hint);
                array_push($actions, $action);
            }
        }
        return $actions;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Split::make([
                    ImageColumn::make('manuscript_type.name')
                        ->label('photo')
                        ->circular()
                        ->getStateUsing(fn(Model $record) => Helper::GenerateUiAvatar(str_replace(' ', '+', $record->manuscript_type->name)))
                        ->extraImgAttributes(['img' => 'src'])
                        ->grow(false),
                    Tables\Columns\Layout\Stack::make([
                        TextColumn::make('title')->sortable()->size('normal')->formatStateUsing(fn($state) => new HtmlString('<span class="dark:text-gray-300 text-gray-700 font-semibold leading-none">' . $state . '</span>'))->searchable(),
                        TextColumn::make('authors')
                            ->color(fn($state)=>($state['is_primary'])?'danger':'primary')
                            ->formatStateUsing(fn($state) => ($state['is_primary']) ? '*'.($state['first_name'] . ' ' . $state['last_name']) :($state['first_name'] . ' ' . $state['last_name']) )
                            ->extraAttributes(['class' => 'mt-1'])
                            ->badge()
                            ->separator(',')
                    ])

                ]),
                Panel::make([
                    Stack::make([
                        TextColumn::make('id')
                            ->formatStateUsing(function ($record) {
//                               $abstract=(\Safe\json_decode($record->abstract,true));
                                $abstract = $record->abstract;
                                $absHeader = '<div class="font-bold  dark:text-gray-600 text-gray-400 text-sm uppercase tracking-wide">Abstract</div>';
                                $abs = '';
                                if ($abstract !== null) {
                                    foreach ($abstract[0] as $key => $value) {

                                        if ($value !== null) {
                                            $val = str_replace("<p>", "<p class='inline dark:text-gray-300 text-gray-600'>", $value);
                                            if (Eloquent::get_manuscript_sub_heading_from_id($key) == 'Abstract') {
                                                return $absHeader . $val;
                                            }

                                            $abs = $abs . '<div class="inline"><span class="inline italic font-medium dark:text-gray-300 text-gray-700">' . Eloquent::get_manuscript_sub_heading_from_id($key) . ': </span>' . $val . '</div> ';
                                        }
                                    }
                                    return $absHeader . $abs . '</div>';
                                }
                            })
                            ->html()
                    ]),
                ])->collapsible(),
            ])
            ->recordUrl(null)
            ->filters([
                Tables\Filters\TrashedFilter::make()->visible(auth()->user()->hasRole(__('auth.roles.super_user.name'))),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make(),


                    Action::make('download_manuscript')
                        ->action(fn(Model $record) => TableAction::manuscript_dowload($record, __('journal.manuscript.file.type.manuscript.collection')))
                        ->requiresConfirmation()
                        ->icon('heroicon-o-document')
                        ->modalIcon('heroicon-o-document')
                        ->modalIconColor('warning')
                        ->color('primary')
                        ->modalDescription('Are you sure you want to download the Manuscript File?')
                        ->modalSubmitActionLabel('Yes, download the file')
                        ->visible(fn(Model $record) => isset($record->getMedia(__('journal.manuscript.file.type.manuscript.collection'))[0])),

                    Action::make('download_images')
                        ->action(fn(Model $record) => TableAction::manuscript_dowload($record, __('journal.manuscript.file.type.image.collection')))
                        ->requiresConfirmation()
                        ->icon('heroicon-o-photo')
                        ->modalIcon('heroicon-o-photo')
                        ->modalIconColor('warning')
                        ->modalDescription('Are you sure you want to download the Image File?')
                        ->color('primary')
                        ->modalSubmitActionLabel('Yes, download Image file')
                        ->visible(fn(Model $record) => isset($record->getMedia(__('journal.manuscript.file.type.image.collection'))[0])),

                    Action::make('download_agreement')
                        ->action(fn(Model $record) => TableAction::manuscript_dowload($record, __('journal.manuscript.file.type.agreement.collection')))
                        ->requiresConfirmation()
                        ->icon('heroicon-o-check-badge')
                        ->modalIcon('heroicon-o-check-badge')
                        ->modalIconColor('warning')
                        ->color('primary')
                        ->modalSubmitActionLabel('Yes, download the agreement file')
                        ->visible(fn(Model $record) => isset($record->getMedia(__('journal.manuscript.file.type.agreement.collection'))[0])),

                    Action::make('download_consent')
                        ->action(fn(Model $record) => TableAction::manuscript_dowload($record, __('journal.manuscript.file.type.consent.collection')))
                        ->requiresConfirmation()
                        ->icon('heroicon-o-badge-check')
                        ->modalIcon('heroicon-o-badge-check')
                        ->modalIconColor('warning')
                        ->color('primary')
                        ->form(fn(Model $record) => self::confirmation(collection: __('journal.manuscript.file.type.consent.name'), manuscript_type: $record->manuscript_type->prefix, title: $record->title))
                        ->modalSubmitActionLabel('Yes, download the agreement file')
                        ->visible(fn(Model $record) => isset($record->getMedia(__('journal.manuscript.file.type.consent.collection'))[0])),

                    Action::make('download_ethical_approval')
                        ->action(fn(Model $record) => TableAction::manuscript_dowload($record, __('journal.manuscript.file.type.ethical.collection')))
                        ->requiresConfirmation()
                        ->icon('heroicon-o-clipboard-check')
                        ->modalIcon('heroicon-o-clipboard-check')
                        ->modalIconColor('warning')
                        ->color('primary')
                        ->modalSubmitActionLabel('Yes, download the approval file')
                        ->visible(fn(Model $record) => isset($record->getMedia(__('journal.manuscript.file.type.ethical.collection'))[0])),

                    Tables\Actions\DeleteAction::make()->authorize(auth()->user()->hasRole('Super User')),
                    Tables\Actions\ForceDeleteAction::make()->authorize(auth()->user()->hasRole('Super User')),
                    Tables\Actions\RestoreAction::make()->authorize(auth()->user()->hasRole('Super User')),
                ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                    // ...
                ]),
            ]);
    }

    public static function confirmation($collection, $manuscript_type, $title): array
    {
        return [
            ViewField::make('download_confirm')->view('forms.components.download_confirm')->hiddenLabel()
                ->default(['collection' => $collection,
                    'prefix' => $manuscript_type,
                    'title' => $title])
        ];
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
            'index' => Pages\ListManuscripts::route('/'),
            'create' => Pages\CreateManuscript::route('/create'),
            'edit' => Pages\EditManuscript::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
