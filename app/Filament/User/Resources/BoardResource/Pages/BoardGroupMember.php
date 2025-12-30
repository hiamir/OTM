<?php

namespace App\Filament\User\Resources\BoardResource\Pages;

use App\Filament\User\Resources\BoardResource;
use App\Filament\User\Resources\WebsiteResource;
use App\Models\Board;
use App\Models\BoardGroup;
use App\Models\BoardSubGroup;
use App\Models\User;
use App\Models\Website;
use Filament\Actions;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Filament\Pages\SubNavigationPosition;

class BoardGroupMember extends ManageRelatedRecords
{
    protected static string $resource = BoardResource::class;
    protected static string $relationship = 'board_member_group';
    protected static SubNavigationPosition $subNavigationPosition = SubNavigationPosition::End;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    public string|int|null $parentBoard = null;
    public string|int|null|\Illuminate\Database\Eloquent\Model $record;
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

        Log::info('BoardGroupMember mounted', [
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

    public static function getUrl(array $parameters = [], bool $isAbsolute = true, ?string $panel = null, ?\Illuminate\Database\Eloquent\Model $tenant = null): string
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
        return 'Board Group Members';
    }

    /**
     * Define breadcrumbs with website_id.
     */
    public function getBreadcrumbs(): array
    {
        $websiteId = request()->query('website_id');
        $board = Board::find($this->parentBoard);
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
                Select::make('board_group_id')
                    ->options(function () {
                        $query = BoardGroup::where('board_id', $this->parentBoard);
                        if ($websiteId = request()->query('website_id')) {
                            $query->whereHas('board', function (Builder $query) use ($websiteId) {
                                $query->where('website_id', $websiteId);
                            });
                        }
                        return $query->pluck('name', 'id')->toArray();
                    })
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        $set('board_sub_group_id', null);
                        $set('user_id', null);
                        $set('sort', 1);

                        if ($state) {
                            $maxSort = \App\Models\BoardMember::query()
                                ->where('board_id', $this->parentBoard)
                                ->where('board_group_id', $state)
                                ->whereNull('deleted_at')
                                ->max('sort');
                            $set('sort', $maxSort !== null ? (int) $maxSort + 1 : 1);
                            $boardGroup = BoardGroup::find($state);
                            if (!$boardGroup || empty($boardGroup->roles ?? [])) {
                                $set('user_id', null);
                            }
                            Log::info('Board group selected', [
                                'board_group_id' => $state,
                                'max_sort' => $maxSort,
                                'new_sort' => $maxSort !== null ? (int) $maxSort + 1 : 1,
                            ]);
                        }
                    }),
                Select::make('board_sub_group_id')
                    ->options(function (callable $get) {
                        $boardGroupId = $get('board_group_id');
                        if ($boardGroupId) {
                            $query = BoardSubGroup::where('board_group_id', $boardGroupId);
                            if ($websiteId = request()->query('website_id')) {
                                $query->whereHas('boardGroup.board', function (Builder $query) use ($websiteId) {
                                    $query->where('website_id', $websiteId);
                                });
                            }
                            return $query->pluck('name', 'id')->toArray();
                        }
                        return [];
                    })
                    ->reactive()
                    ->placeholder('Select a board sub-group')
                    ->disabled(fn ($get) => !$get('board_group_id'))
                    ->rules([
                        function (callable $get) {
                            return function (string $attribute, $value, \Closure $fail) use ($get) {
                                $boardGroupId = $get('board_group_id');
                                if ($value && $boardGroupId) {
                                    $subGroup = BoardSubGroup::where('id', $value)
                                        ->where('board_group_id', $boardGroupId)
                                        ->first();
                                    if (!$subGroup) {
                                        $fail('The selected board sub-group does not belong to the selected board group.');
                                    }
                                }
                            };
                        }
                    ])
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        $set('user_id', null);
                        $set('sort', 1);

                        if ($state) {
                            $boardGroupId = $get('board_group_id');
                            $subGroup = BoardSubGroup::where('id', $state)
                                ->where('board_group_id', $boardGroupId)
                                ->first();
                            if (!$subGroup) {
                                $set('sort', 1);
                                $set('user_id', null);
                                return;
                            }

                            $maxSort = \App\Models\BoardMember::query()
                                ->where('board_id', $this->parentBoard)
                                ->where('board_group_id', $boardGroupId)
                                ->where('board_sub_group_id', $state)
                                ->whereNull('deleted_at')
                                ->max('sort');
                            $set('sort', $maxSort !== null ? (int) $maxSort + 1 : 1);

                            $boardSubGroup = BoardSubGroup::find($state);
                            if (!$boardSubGroup || empty($boardSubGroup->roles ?? [])) {
                                $set('user_id', null);
                            }
                            Log::info('Board sub-group selected', [
                                'board_sub_group_id' => $state,
                                'board_group_id' => $boardGroupId,
                                'max_sort' => $maxSort,
                                'new_sort' => $maxSort !== null ? (int) $maxSort + 1 : 1,
                            ]);
                        }
                    }),
                Select::make('user_id')
                    ->options(function (callable $get, $record) {
                        $record = is_array($record) ? (object)$record : $record;
                        $boardSubGroupId = $get('board_sub_group_id');
                        $boardGroupId = $get('board_group_id');
                        $query = User::query();

                        $existingUserIds = \App\Models\BoardMember::query()
                            ->where('board_id', $this->parentBoard)
                            ->whereNull('deleted_at')
                            ->pluck('user_id')
                            ->toArray();

                        if ($record && !empty($record->user_id)) {
                            $existingUserIds = array_diff($existingUserIds, [$record->user_id]);
                        }

                        if ($boardSubGroupId) {
                            $boardSubGroup = BoardSubGroup::find($boardSubGroupId);
                            $roleIds = $boardSubGroup && is_array($boardSubGroup->roles)
                                ? array_values(array_filter($boardSubGroup->roles, fn($role) => $role !== null))
                                : [];
                            Log::info('BoardSubGroup roles check', [
                                'board_sub_group_id' => $boardSubGroupId,
                                'roles' => $boardSubGroup ? $boardSubGroup->roles : null,
                                'filtered_role_ids' => $roleIds
                            ]);

                            if (!empty($roleIds)) {
                                $userIdsWithRoles = DB::table('model_has_roles')
                                    ->whereIn('role_id', $roleIds)
                                    ->where('model_type', User::class)
                                    ->pluck('model_id')
                                    ->toArray();
                                if (!empty($userIdsWithRoles)) {
                                    $query->whereIn('id', $userIdsWithRoles);
                                } else {
                                    return [];
                                }
                            } else {
                                return [];
                            }
                        } elseif ($boardGroupId) {
                            $boardGroup = BoardGroup::find($boardGroupId);
                            $roleIds = $boardGroup && is_array($boardGroup->roles)
                                ? array_values(array_filter($boardGroup->roles, fn($role) => $role !== null))
                                : [];
                            Log::info('BoardGroup roles check', [
                                'board_group_id' => $boardGroupId,
                                'roles' => $boardGroup ? $boardGroup->roles : null,
                                'filtered_role_ids' => $roleIds
                            ]);

                            if (!empty($roleIds)) {
                                $userIdsWithRoles = DB::table('model_has_roles')
                                    ->whereIn('role_id', $roleIds)
                                    ->where('model_type', User::class)
                                    ->pluck('model_id')
                                    ->toArray();
                                if (!empty($userIdsWithRoles)) {
                                    $query->whereIn('id', $userIdsWithRoles);
                                } else {
                                    return [];
                                }
                            } else {
                                return [];
                            }
                        } else {
                            return [];
                        }

                        $query->whereNotIn('id', $existingUserIds);
                        return $query->get()->pluck('full_name', 'id')->toArray();
                    })
                    ->searchable()
                    ->required(fn ($get) => !empty(BoardSubGroup::find($get('board_sub_group_id'))?->roles ?? []) || !empty(BoardGroup::find($get('board_group_id'))?->roles ?? []))
                    ->reactive()
                    ->disabled(fn ($get) => !$get('board_group_id') || (!$get('board_sub_group_id') && empty(BoardGroup::find($get('board_group_id'))?->roles ?? [])))
                    ->placeholder(fn ($get) => !$get('board_group_id') ? 'Select a board group first' : (!$get('board_sub_group_id') && empty(BoardGroup::find($get('board_group_id'))?->roles ?? []) ? 'No roles found' : 'Select a user'))
                    ->default(function ($record, callable $get) {
                        $record = is_array($record) ? (object)$record : $record;
                        $boardSubGroupId = $get('board_sub_group_id');
                        $boardGroupId = $get('board_group_id');
                        $boardSubGroup = BoardSubGroup::find($boardSubGroupId);
                        $boardGroup = BoardGroup::find($boardGroupId);
                        $roles = $boardSubGroup ? ($boardSubGroup->roles ?? []) : ($boardGroup ? ($boardGroup->roles ?? []) : []);
                        return (!$boardGroupId || empty($roles)) ? null : ($record ? ($record->user_id ?? null) : null);
                    }),
                TextInput::make('sort')
                    ->numeric()
                    ->minValue(1)
                    ->required()
                    ->default(function ($get) {
                        $boardGroupId = $get('board_group_id');
                        $boardSubGroupId = $get('board_sub_group_id');
                        $query = \App\Models\BoardMember::query()
                            ->where('board_id', $this->parentBoard)
                            ->where('board_group_id', $boardGroupId)
                            ->whereNull('deleted_at');

                        if ($boardSubGroupId) {
                            $query->where('board_sub_group_id', $boardSubGroupId);
                        } else {
                            $query->whereNull('board_sub_group_id');
                        }

                        $maxSort = $query->max('sort');
                        $defaultSort = $maxSort !== null ? (int) $maxSort + 1 : 1;
                        Log::info('Calculating default sort', [
                            'board_id' => $this->parentBoard,
                            'board_group_id' => $boardGroupId,
                            'board_sub_group_id' => $boardSubGroupId,
                            'max_sort' => $maxSort,
                            'default_sort' => $defaultSort,
                        ]);
                        return $defaultSort;
                    })
                    ->rules([
                        function (callable $get) {
                            return function (string $attribute, $value, \Closure $fail) use ($get) {
                                $sort = (int) $value;
                                $boardGroupId = (int) $get('board_group_id');
                                $boardSubGroupId = (int) $get('board_sub_group_id');

                                $record = $this->getMountedTableActionRecord();

                                if (!$sort || !$boardGroupId) {
                                    return;
                                }

                                if ($record && $record instanceof \App\Models\BoardMember) {
                                    if (
                                        $record->sort === $sort &&
                                        $record->board_group_id === $boardGroupId &&
                                        $record->board_sub_group_id === $boardSubGroupId &&
                                        $record->board_id === $this->parentBoard
                                    ) {
                                        return;
                                    }
                                }

                                $query = \App\Models\BoardMember::query()
                                    ->where('board_id', $this->parentBoard)
                                    ->where('board_group_id', $boardGroupId)
                                    ->where('sort', $sort)
                                    ->whereNull('deleted_at');

                                if ($boardSubGroupId) {
                                    $query->where('board_sub_group_id', $boardSubGroupId);
                                } else {
                                    $query->whereNull('board_sub_group_id');
                                }

                                if ($record && $record instanceof \App\Models\BoardMember) {
                                    $query->where('id', '!=', $record->id);
                                }

                                if ($query->exists()) {
                                    $fail("This sort number is already taken in the selected board sub-group or group.");
                                }
                            };
                        }
                    ])
                    ->reactive()
                    ->helperText(function ($get) {
                        $boardGroupId = $get('board_group_id');
                        $boardSubGroupId = $get('board_sub_group_id');
                        if (!$boardGroupId) {
                            return 'Select a board group to assign a unique sort value.';
                        }
                        $query = \App\Models\BoardMember::query()
                            ->where('board_id', $this->parentBoard)
                            ->where('board_group_id', $boardGroupId);
                        if ($boardSubGroupId) {
                            $query->where('board_sub_group_id', $boardSubGroupId);
                        } else {
                            $query->whereNull('board_sub_group_id');
                        }
                        $existingSorts = $query->pluck('sort')->sort()->implode(', ');
                        return $existingSorts ? 'Existing sort values: ' . $existingSorts : 'No sort values assigned yet.';
                    }),
                DatePicker::make('start_date')
                    ->native(false)
                    ->weekStartsOnSunday()
                    ->closeOnDateSelection()
                    ->prefix('Since')
                    ->maxDate(now())
                    ->reactive()
                    ->required(),
                DatePicker::make('end_date')
                    ->native(false)
                    ->weekStartsOnSunday()
                    ->closeOnDateSelection()
                    ->prefix('End')
                    ->minDate(fn ($get) => $get('start_date') ?: now())
                    ->rules(['after_or_equal:start_date'])
                    ->validationMessages([
                        'after_or_equal' => 'The end date must be the same as or after the start date.',
                    ]),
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
                ->query(\App\Models\BoardMember::where('id', 0))
                ->emptyStateHeading('Invalid Website ID')
                ->emptyStateDescription($this->invalidWebsiteMessage)
                ->headerActions([])
                ->actions([])
                ->bulkActions([]);
        }

        return $table
            ->query(function () {
                $board = Board::find($this->parentBoard);
                if (!$board) {
                    Log::error('Board not found', ['parentBoard' => $this->parentBoard]);
                    return \App\Models\BoardMember::where('board_id', $this->parentBoard);
                }
                $query = $board->board_member_group();
                if ($websiteId = request()->query('website_id')) {
                    $query->whereHas('board', function (Builder $query) use ($websiteId) {
                        $query->where('website_id', $websiteId);
                    });
                }
                Log::info('BoardGroupMember table query', [
                    'parentBoard' => $this->parentBoard,
                    'website_id' => $websiteId,
                    'query' => $query->toSql(),
                    'bindings' => $query->getBindings(),
                ]);
                return $query;
            })
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('user.full_name')
                    ->description(function ($record) {
                        if ($record->board_sub_group_id) {
                            return ($record->boardGroup?->name ?? 'N/A') . '/' . ($record->boardSubGroup?->name ?? 'N/A');
                        }
                        return $record->boardGroup?->name ?? 'N/A';
                    })
                    ->sortable()
                    ->searchable(),
                TextColumn::make('boardGroup.name')
                    ->label('Board Group')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('boardSubGroup.name')
                    ->label('Board Sub-Group')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('sort')
                    ->label('Sort Order')
                    ->getStateUsing(function ($record) {
                        return $record->sort;
                    })
                    ->sortable(query: function ($query, $direction) {
                        return $query->orderBy('board_members.sort', $direction);
                    }),
                TextColumn::make('date_range')
                    ->label('Date Range')
                    ->getStateUsing(function ($record) {
                        $startDate = $record->start_date ? \Carbon\Carbon::parse($record->start_date)->format('F j, Y') : 'N/A';
                        $endDate = $record->end_date ? \Carbon\Carbon::parse($record->end_date)->format('F j, Y') : 'Current';
                        return "{$startDate} - {$endDate}";
                    })
                    ->sortable(query: function ($query, $direction) {
                        return $query->orderBy('board_members.start_date', $direction);
                    })
                    ->wrap(),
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
            ->filters([
                SelectFilter::make('board_group_id')
                    ->label('Board Group')
                    ->options(function () {
                        $query = BoardGroup::query();
                        if ($websiteId = request()->query('website_id')) {
                            $query->whereHas('board', function (Builder $query) use ($websiteId) {
                                $query->where('website_id', $websiteId);
                            });
                        }
                        return $query->pluck('name', 'id')->toArray();
                    })
                    ->query(function ($query, $state) {
                        if ($state['value']) {
                            $query->where('board_group_id', $state['value']);
                        }
                    })
                    ->default(null),
                SelectFilter::make('end_date')
                    ->label('Members Status')
                    ->options([
                        'current' => 'Current Members',
                        'previous' => 'Previous Members',
                    ])
                    ->query(function ($query, $state) {
                        if ($state['value'] === 'current') {
                            $query->whereNull('end_date');
                        } elseif ($state['value'] === 'previous') {
                            $query->whereNotNull('end_date');
                        }
                    })
                    ->default(''),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->hidden(!$this->isWebsiteIdValid)
                    ->mutateFormDataUsing(function ($data) {
                        $data['board_id'] = $this->parentBoard;
                        if (!isset($data['sort'])) {
                            $query = \App\Models\BoardMember::query()
                                ->where('board_id', $this->parentBoard)
                                ->where('board_group_id', $data['board_group_id'])
                                ->whereNull('deleted_at');
                            if ($data['board_sub_group_id']) {
                                $query->where('board_sub_group_id', $data['board_sub_group_id']);
                            } else {
                                $query->whereNull('board_sub_group_id');
                            }
                            $maxSort = $query->max('sort');
                            $data['sort'] = $maxSort !== null ? (int) $maxSort + 1 : 1;
                        }
                        Log::info('Creating board group member', ['data' => $data]);
                        return $data;
                    })
                    ->after(function ($record) {
                        Log::info('Board group member created', ['record' => $record->toArray()]);
                    }),
                Tables\Actions\AssociateAction::make()
                    ->hidden(!$this->isWebsiteIdValid),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->hidden(!$this->isWebsiteIdValid),
                Tables\Actions\EditAction::make()
                    ->hidden(!$this->isWebsiteIdValid),
                Tables\Actions\DeleteAction::make()
                    ->hidden(!$this->isWebsiteIdValid),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DissociateBulkAction::make()
                        ->hidden(!$this->isWebsiteIdValid),
                    Tables\Actions\DeleteBulkAction::make()
                        ->hidden(!$this->isWebsiteIdValid),
                ]),
            ])
            ->emptyStateHeading('No board group members found')
            ->emptyStateDescription('Create a board group member to get started.')
            ->defaultSort(function ($query) {
                return $query->orderBy('board_members.board_group_id', 'asc')
                    ->orderBy('board_members.sort', 'asc');
            });
    }

    public static function getRecordSubNavigation(\Filament\Resources\Pages\Page $page): array
    {
        $websiteId = request()->query('website_id');
        return $page->generateNavigationItems([
            ViewBoard::class => ['website_id' => $websiteId],
            BoardGroup::class => ['website_id' => $websiteId],
            BoardSubGroup::class => ['website_id' => $websiteId],
            self::class => ['website_id' => $websiteId],
        ]);
    }
}
