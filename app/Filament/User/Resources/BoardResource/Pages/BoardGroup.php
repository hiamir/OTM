<?php

namespace App\Filament\User\Resources\BoardResource\Pages;

use App\Filament\User\Resources\BoardResource;
use App\Filament\User\Resources\WebsiteResource;
use App\Models\Website;
use Filament\Actions;
use Filament\Forms;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Filament\Pages\SubNavigationPosition;
use Filament\Tables\Actions\Action as TableAction;

class BoardGroup extends ManageRelatedRecords
{
    protected static string $resource = BoardResource::class;

    public string|int|null $parentBoard = null;
    public string|int|null $parentGroup = null;
    protected static string $relationship = 'board_group';
    protected static SubNavigationPosition $subNavigationPosition = SubNavigationPosition::End;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public string|int|null|Model $record;

    protected bool $isWebsiteIdValid = true;
    protected ?string $invalidWebsiteMessage = null;

    public function mount(int|string $record): void
    {
        $this->parentBoard = $record;
        parent::mount($record);
        $websiteId = request()->query('website_id');

        if (empty($websiteId)) {
            $this->invalidWebsiteMessage = 'Website ID is missing or empty.';
            $this->isWebsiteIdValid = false;
            $this->sendNotification();
            redirect()->to(WebsiteResource::getUrl('index'));
        } elseif (!Website::where('id', $websiteId)->exists()) {
            $this->invalidWebsiteMessage = 'The provided Website ID is invalid.';
            $this->isWebsiteIdValid = false;
            $this->sendNotification();
            redirect()->to(WebsiteResource::getUrl('index'));
        }

        Log::info('BoardGroup mounted', [
            'record_id' => $this->record->id ?? 'null',
            'website_id' => $websiteId,
            'is_valid' => $this->isWebsiteIdValid(),
        ]);
    }

    /**
     * Validate website_id with caching.
     */
    protected function isWebsiteIdValid(): bool
    {
        static $isValid = null;
        if ($isValid !== null) {
            return $isValid;
        }

        $websiteId = request()->query('website_id');
        $isValid = !empty($websiteId) && Website::where('id', $websiteId)->exists();
        return $isValid;
    }

    protected function sendNotification(): void
    {
        if ($this->invalidWebsiteMessage) {
            Notification::make()
                ->title('Invalid Website')
                ->body($this->invalidWebsiteMessage)
                ->danger()
                ->persistent()
                ->send();
        }
    }

    public static function getUrl(array $parameters = [], bool $isAbsolute = true, ?string $panel = null, ?Model $tenant = null): string
    {
        $url = parent::getUrl($parameters, $isAbsolute, $panel, $tenant);
        if ($websiteId = request()->query('website_id')) {
            $url .= (parse_url($url, PHP_URL_QUERY) ? '&' : '?') . 'website_id=' . $websiteId;
        } else {
            Log::warning('website_id missing in getUrl', ['parameters' => $parameters]);
        }
        return $url;
    }

    public static function getNavigationLabel(): string
    {
        return 'Board Groups';
    }

    public function getBreadcrumbs(): array
    {
        $websiteId = request()->query('website_id');
        $board = \App\Models\Board::find($this->parentBoard);
        $breadcrumbs = [];

        // Domains breadcrumb
        $breadcrumbs[WebsiteResource::getUrl('index')] = 'Domains';

        if (!$this->isWebsiteIdValid) {
            return $breadcrumbs;
        }

        // Website breadcrumb
        if ($websiteId && ($website = Website::find($websiteId))) {
            $breadcrumbs[WebsiteResource::getUrl('view', ['record' => $websiteId, 'website_id' => $websiteId])] = $website->name ?? 'Website';
        } else {
            $breadcrumbs[] = 'Website';
        }

        // Boards breadcrumb
        $breadcrumbs[BoardResource::getUrl('index', ['website_id' => $websiteId])] = 'Boards';

        // Current board breadcrumb
        if ($board) {
            $breadcrumbs[BoardResource::getUrl('view', ['record' => $this->parentBoard, 'website_id' => $websiteId])] = $board->name ?? 'Board';
        }

        // Current page
        $breadcrumbs[] = $this->getNavigationLabel();

        return $breadcrumbs;
    }

    public function form(Form $form): Form
    {
        if (!$this->isWebsiteIdValid) {
            return $form->schema([
                Placeholder::make('invalid_website')
                    ->content($this->invalidWebsiteMessage)
                    ->columnSpanFull()
            ]);
        }

        return $form
            ->schema([
                Select::make('board_id')
                    ->relationship('board', 'name')
                    ->required()
                    ->reactive()
                    ->options(function () {
                        $query = \App\Models\Board::query();
                        if ($websiteId = request()->query('website_id')) {
                            $query->where('website_id', $websiteId);
                        }
                        return $query->pluck('name', 'id')->toArray();
                    })
                    ->default($this->parentBoard)
                    ->afterStateUpdated(function ($state, callable $set) {
                        if (!$state) {
                            Log::debug('No board_id selected in afterStateUpdated', ['board_id' => $state]);
                            $set('sort', 1);
                            return;
                        }
                        $maxSort = \App\Models\BoardGroup::where('board_id', $state)->max('sort') ?? 0;
                        Log::debug('Board ID updated', [
                            'board_id' => $state,
                            'max_sort' => $maxSort,
                            'new_sort' => $maxSort + 1,
                        ]);
                        $set('sort', $maxSort + 1);
                    }),
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('sort')
                    ->numeric()
                    ->required()
                    ->minValue(1)
                    ->default(function ($get) {
                        $boardId = $get('board_id');
                        if (!$boardId) {
                            Log::debug('No board_id for sort default', ['board_id' => null]);
                            return 1;
                        }
                        $maxSort = \App\Models\BoardGroup::where('board_id', $boardId)->max('sort') ?? 0;
                        Log::debug('Calculating default sort', [
                            'board_id' => $boardId,
                            'max_sort' => $maxSort,
                            'default_sort' => $maxSort + 1,
                        ]);
                        return $maxSort + 1;
                    })
                    ->rules(function (Forms\Get $get, $record) {
                        return [
                            Rule::unique('board_groups', 'sort')
                                ->where('board_id', $get('board_id'))
                                ->ignore($record?->id),
                        ];
                    })
                    ->validationMessages([
                        'unique' => 'The sort value is already taken for this board. Please choose another.',
                    ])
                    ->reactive()
                    ->helperText(function ($get) {
                        $boardId = $get('board_id');
                        if (!$boardId) {
                            return 'Select a board to assign a unique sort value.';
                        }
                        $existingSorts = \App\Models\BoardGroup::where('board_id', $boardId)
                            ->pluck('sort')
                            ->sort()
                            ->implode(', ');
                        return $existingSorts ? 'Existing sort values for this board: ' . $existingSorts : 'No sort values assigned yet.';
                    }),
                Select::make('roles')
                    ->multiple()
                    ->options(function () {
                        return \App\Models\Role::pluck('name', 'id')->toArray();
                    })
                    ->preload()
                    ->reactive()
                    ->label('Roles')
                    ->helperText('Select multiple roles to assign to this board group.')
                    ->getOptionLabelFromRecordUsing(function ($record) {
                        return $record->name;
                    })
                    ->default(function ($record) {
                        return $record->roles ?? [];
                    }),
            ]);
    }

    public function table(Table $table): Table
    {
        if (!$this->isWebsiteIdValid) {
            return $table
                ->columns([
                    TextColumn::make('error')
                        ->label('Error')
                        ->getStateUsing(fn () => $this->invalidWebsiteMessage)
                        ->wrap()
                        ->extraAttributes(['class' => 'text-red-600 font-medium'])
                ])
                ->query(\App\Models\BoardGroup::where('id', 0))
                ->emptyStateHeading('Invalid Website ID')
                ->emptyStateDescription($this->invalidWebsiteMessage)
                ->headerActions([])
                ->actions([])
                ->bulkActions([]);
        }

        return $table
            ->query(function () {
                $board = \App\Models\Board::find($this->parentBoard);
                if (!$board) {
                    Log::error('Board not found', ['parentBoard' => $this->parentBoard]);
                    return \App\Models\BoardGroup::where('board_id', $this->parentBoard);
                }
                $query = $board->board_group();
                if ($websiteId = request()->query('website_id')) {
                    $query->whereHas('board', function (Builder $query) use ($websiteId) {
                        $query->where('website_id', $websiteId);
                    });
                }
                if ($this->parentGroup) {
                    $query->where('board_groups.id', $this->parentGroup);
                }
                Log::debug('BoardGroup table query', [
                    'parentBoard' => $this->parentBoard,
                    'parentGroup' => $this->parentGroup,
                    'website_id' => $websiteId,
                    'query' => $query->toSql(),
                    'bindings' => $query->getBindings(),
                    'results' => $query->get()->toArray(),
                ]);
                return $query;
            })
            ->emptyStateHeading('No board groups found')
            ->emptyStateDescription('Create a board group to get started.')
            ->columns([
                TextColumn::make('board.name')
                    ->label('Board')
                    ->sortable()
                    ->searchable()
                    ->getStateUsing(function ($record) {
                        return $record->board ? $record->board->name : 'N/A';
                    }),
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('sort')
                    ->label('Sort Order')
                    ->sortable(),
                TextColumn::make('roles')
                    ->label('Roles')
                    ->getStateUsing(function ($record) {
                        if (!$record->roles || empty($record->roles)) {
                            return 'None';
                        }
                        $roles = \App\Models\Role::whereIn('id', $record->roles)->pluck('name')->toArray();
                        return implode(', ', $roles);
                    })
                    ->sortable(false)
                    ->searchable(false),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->hidden(!$this->isWebsiteIdValid)
                    ->mutateFormDataUsing(function ($data) {
                        $data['board_id'] = $this->parentBoard;
                        Log::debug('Creating board group', ['data' => $data]);
                        return $data;
                    })
                    ->after(function ($record) {
                        Log::debug('Board group created', ['record' => $record->toArray()]);
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->hidden(!$this->isWebsiteIdValid),
                Tables\Actions\DeleteAction::make()
                    ->hidden(!$this->isWebsiteIdValid),
                Tables\Actions\Action::make('sub-group')
                    ->label('Manage Sub-Groups')
                    ->hidden(!$this->isWebsiteIdValid)
                    ->url(function ($record) {
                        $url = BoardResource::getUrl('sub-group', [
                            'record' => $this->parentBoard,
                            'boardGroupRecord' => $record->id,
                            'website_id' => request()->query('website_id'),
                        ]);
                        Log::debug('Navigating to SubGroup', [
                            'board_id' => $this->parentBoard,
                            'board_group_id' => $record->id,
                            'website_id' => request()->query('website_id'),
                            'url' => $url,
                        ]);
                        return $url;
                    })
                    ->icon('heroicon-o-rectangle-stack'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->hidden(!$this->isWebsiteIdValid),
                ]),
            ]);
    }

    public static function getRecordSubNavigation(\Filament\Resources\Pages\Page $page): array
    {
        $websiteId = request()->query('website_id');
        return $page->generateNavigationItems([
            ViewBoard::class => ['website_id' => $websiteId],
            self::class => ['website_id' => $websiteId],
            BoardSubGroup::class => ['website_id' => $websiteId],
        ]);
    }
}
