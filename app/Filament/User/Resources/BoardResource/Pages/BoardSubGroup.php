<?php

namespace App\Filament\User\Resources\BoardResource\Pages;

use App\Filament\User\Resources\BoardResource;
use App\Filament\User\Resources\WebsiteResource;
use App\Models\Website;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Actions;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class BoardSubGroup extends ManageRelatedRecords
{
    protected static string $resource = BoardResource::class;

    public string|int|null $parentBoard = null;

    public int|null $parentGroup = null;

    protected static string $relationship = 'board_sub_groups';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public string|int|null|\Illuminate\Database\Eloquent\Model $record;

    protected bool $isWebsiteIdValid = true;
    protected ?string $invalidWebsiteMessage = null;

    public function mount(int|string $record, int|string|null $boardGroupRecord = null): void
    {
        $this->parentBoard = $record;
        $this->parentGroup = $boardGroupRecord;
        $websiteId = request()->query('website_id');
        // Validate boardGroupRecord to ensure it's a valid BoardGroup ID
        if (
            $boardGroupRecord &&
            ($boardGroupRecord === $record || !\App\Models\BoardGroup::where('id', $boardGroupRecord)->where('board_id', $record)->exists())
        ) {
            Log::error('Invalid boardGroupRecord provided', [
                'boardGroupRecord' => $boardGroupRecord,
                'parentBoard' => $record,
                'is_board_id' => $boardGroupRecord === $record,
            ]);
            $this->parentGroup = null; // Reset to null if invalid or matches board_id
        }

        $this->record = $this->parentGroup ?? $record;

        if (empty($websiteId)) {
            $this->invalidWebsiteMessage = 'Website ID is missing or empty.';
            $this->sendNotification();
            redirect()->to(WebsiteResource::getUrl('index'));
        } elseif (!Website::where('id', $websiteId)->exists()) {
            $this->invalidWebsiteMessage = 'The provided Website ID is invalid.';
            $this->sendNotification();
            redirect()->to(WebsiteResource::getUrl('index'));
        }

        Log::debug('BoardSubGroup mount', [
            'record' => $record,
            'boardGroupRecord' => $boardGroupRecord,
            'parentBoard' => $this->parentBoard,
            'parentGroup' => $this->parentGroup,
            'website_id' => request()->query('website_id'),
            'is_website_id_valid' => $this->isWebsiteIdValid,
            'route_parameters' => \Illuminate\Support\Facades\Route::current()->parameters(),
        ]);

        // Redirect if no BoardGroups exist for the board
        if (!\App\Models\BoardGroup::where('board_id', $this->parentBoard)->exists()) {
            Log::warning('No BoardGroups for board, redirecting', ['parentBoard' => $this->parentBoard]);
            $this->redirect(BoardResource::getUrl('index'), navigate: true);
        }

        // Use confirmed correct parent::mount call
        parent::mount($record ?? $this->parentGroup);
    }

    /**
     * Validate website_id from query parameter.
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

    protected function handleMissingWebsiteId(): void
    {
        $this->isWebsiteIdValid = false;
        $this->invalidWebsiteMessage = 'Website ID parameter is missing. Please provide a valid website ID.';
        $this->sendNotification();
    }

    protected function handleEmptyWebsiteId(): void
    {
        $this->isWebsiteIdValid = false;
        $this->invalidWebsiteMessage = 'Empty website ID provided. Please select a valid website.';
        $this->sendNotification();
    }

    protected function handleInvalidWebsiteId(string $websiteId): void
    {
        Log::warning('Invalid website_id provided', ['website_id' => $websiteId]);
        $this->isWebsiteIdValid = false;
        $this->invalidWebsiteMessage = 'The provided website ID is invalid. Please select a valid website.';
        $this->sendNotification();
    }

    protected function sendNotification(): void
    {
        \Filament\Notifications\Notification::make()
            ->title('Invalid Website')
            ->body($this->invalidWebsiteMessage)
            ->danger()
            ->persistent()
            ->send();
    }

    public static function getNavigationLabel(): string
    {
        return 'Sub Board Group';
    }

    public function getBreadcrumbs(): array
    {
        $websiteId = request()->query('website_id');
        $board = \App\Models\Board::find($this->parentBoard);
        $boardGroup = \App\Models\BoardGroup::find($this->parentGroup);
        $breadcrumbs = [];

        // Add Domains breadcrumb (list of websites)
        $breadcrumbs[\App\Filament\User\Resources\WebsiteResource::getUrl('index')] = 'Domains';

        // If website_id is invalid, show only Domains
        if (!$this->isWebsiteIdValid) {
            return $breadcrumbs;
        }

        // Add website breadcrumb
        if ($websiteId && ($website = \App\Models\Website::find($websiteId))) {
            $websiteUrl = \App\Filament\User\Resources\WebsiteResource::getUrl('view', ['record' => $websiteId]);
            $breadcrumbs[$websiteUrl] = $website->name ?? 'Website';
        } else {
            $breadcrumbs[] = 'Website'; // Non-clickable if no website_id or website not found
        }

        // Add parent resource (Boards) with website_id
        $breadcrumbs[BoardResource::getUrl('index', ['website_id' => $websiteId])] = 'Boards';

        // Add current board with website_id
        if ($board) {
            $boardUrl = BoardResource::getUrl('view', ['record' => $this->parentBoard, 'website_id' => $websiteId]);
            $breadcrumbs[$boardUrl] = $board->name ?? 'Board';
        }

        // Add parent board group with website_id
        if ($boardGroup) {
            $boardGroupUrl = BoardResource::getUrl('group', ['record' => $this->parentBoard, 'website_id' => $websiteId]);
            $breadcrumbs[$boardGroupUrl] = $boardGroup->name ?? 'Board Group';
        }

        // Add current page (Sub Board Group)
        $breadcrumbs[] = $this->getNavigationLabel();

        return $breadcrumbs;
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('board_group_id')
                    ->label('Board Group')
                    ->relationship('board_group', 'name')
                    ->selectablePlaceholder(false)
                    ->disabled(true)
                    ->dehydrated()
                    ->options(function () {
                        // Load only valid BoardGroup IDs for the current board
                        $options = \App\Models\BoardGroup::where('id', $this->parentGroup)
                            ->pluck('name', 'id')
                            ->toArray();
                        Log::debug('BoardGroup options for board_group_id', [
                            'parentBoard' => $this->parentBoard,
                            'options' => $options,
                        ]);
                        return $options;
                    })
                    ->default(function () {
                        // Only use parentGroup if it's valid
                        if ($this->parentGroup && \App\Models\BoardGroup::where('id', $this->parentGroup)->where('board_id', $this->parentBoard)->exists()) {
                            Log::debug('Using valid parentGroup as default', ['parentGroup' => $this->parentGroup]);
                            return $this->parentGroup;
                        }
                        // Fallback to the first available BoardGroup ID
                        $firstGroupId = \App\Models\BoardGroup::where('id', $this->parentGroup)->first()?->id;
                        Log::debug('Falling back to first BoardGroup ID or null', [
                            'parentBoard' => $this->parentBoard,
                            'firstGroupId' => $firstGroupId,
                        ]);
                        return $firstGroupId ?? null;
                    })
                    ->required()
                    ->rules([
                        'exists:board_groups,id',
                        function ($get) {
                            // Ensure board_group_id belongs to the current board
                            return function (string $attribute, $value, \Closure $fail) use ($get) {
                                if (!\App\Models\BoardGroup::where('id', $value)->where('id', $this->parentGroup)->exists()) {
                                    $fail('The selected board group is invalid or does not belong to the current board.');
                                }
                            };
                        },
                    ])
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if (!$state) {
                            Log::debug('No board_group_id selected in afterStateUpdated', ['board_group_id' => $state]);
                            $set('sort', 1);
                            return;
                        }
                        $maxSort = \App\Models\BoardSubGroup::where('board_group_id', $state)
                                ->max('sort') ?? 0;
                        Log::debug('Board Group ID updated', [
                            'board_group_id' => $state,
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
                        $boardGroupId = $get('board_group_id');
                        if (!$boardGroupId) {
                            Log::debug('No board_group_id for sort default', ['board_group_id' => null]);
                            return 1;
                        }
                        $maxSort = \App\Models\BoardSubGroup::where('board_group_id', $boardGroupId)
                                ->max('sort') ?? 0;
                        Log::debug('Calculating default sort', [
                            'board_group_id' => $boardGroupId,
                            'max_sort' => $maxSort,
                            'default_sort' => $maxSort + 1,
                        ]);
                        return $maxSort + 1;
                    })
                    ->rules([
                        function ($get, $record) {
                            // $record is null during creation, non-null during updates
                            return Rule::unique('board_sub_groups', 'sort')
                                ->where('board_group_id', $get('board_group_id'))
                                ->ignore($record?->id); // Ignore the current record's ID during updates
                        },
                    ])
                    ->validationMessages([
                        'unique' => 'The sort value is already taken for this board group. Please choose another.',
                    ])
                    ->reactive()
                    ->helperText(function ($get) {
                        $boardGroupId = $get('board_group_id');
                        if (!$boardGroupId) {
                            return 'Select a board group to assign a unique sort value.';
                        }
                        $existingSorts = \App\Models\BoardSubGroup::where('board_group_id', $boardGroupId)
                            ->pluck('sort')
                            ->sort()
                            ->implode(', ');
                        return $existingSorts ? 'Existing sort values for this board group: ' . $existingSorts : 'No sort values assigned yet.';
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
                ->query(\App\Models\BoardGroup::where('id', 0)) // Empty query to prevent data loading
                ->emptyStateHeading('Invalid Website ID')
                ->emptyStateDescription($this->invalidWebsiteMessage)
                ->headerActions([])
                ->actions([])
                ->bulkActions([]);
        }

        return $table
            ->reorderable('sort')
            ->defaultSort('sort', 'asc')
            ->persistSortInSession()
            ->columns([
                // Board Group Select Column with Badge
                TextColumn::make('board_group_id')
                    ->label('Board Group')
                    ->badge()
                    ->getStateUsing(function ($record) {
                        return $record->board_group ? $record->board_group->name : 'N/A';
                    })
                    ->toggleable(isToggledHiddenByDefault: false)
                    ->extraAttributes(['class' => 'pb-3 px-0']) // Adding padding to the badge
                    ->sortable(),
                // Other Columns
                Tables\Columns\TextInputColumn::make('name')
                    ->label('Sub Group Name')
                    ->rules(['required', 'max:255', 'unique:board_sub_groups,name'])
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: false)
                    ->extraAttributes(['class' => 'px-0 w-auto text-sm', 'style' => 'max-width: 250px;'])
                    ->afterStateUpdated(function (Forms\Set $set, $state) {
                        // Trigger notification when the input state is updated
                        \Filament\Notifications\Notification::make()
                            ->title('Success')
                            ->body('Sub Group Name has been updated successfully.')
                            ->success()
                            ->send();
                    }),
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
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->mutateFormDataUsing(function ($data) {
                        $data['board_id'] = $this->parentBoard;
                        return $data;
                    }),
                Tables\Actions\AssociateAction::make(),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                    Tables\Actions\Action::make('Timestamps')
                        ->label('View Timestamps')
                        ->icon('heroicon-m-clock') // Clock icon
                        ->modalHeading('Timestamps')
                        ->modalSubmitActionLabel('Close')
                        ->modalActions(function ($action) {
                            // Remove the submit button
                            return []; // Returning an empty array hides the submit button
                        })
                        ->modalWidth('sm')
                        ->action(function ($record) {
                            // No action needed, we are only showing modal
                        })
                        ->modalContent(fn ($record) => view('filament.user.tables.actions.timestamps-modal', [
                            'record' => $record,
                        ])),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public function reorderTable(array $order): void
    {
        DB::transaction(function () use ($order) {
            $records = $this->getRelationship()->whereIn('board_sub_groups.id', $order)->get();

            foreach ($records as $record) {
                $record->updateQuietly(['sort' => $record->sort + 10000]);
            }

            foreach ($order as $index => $id) {
                $record = $records->firstWhere('id', $id);
                if ($record) {
                    $record->updateQuietly(['sort' => $index + 1]);
                }
            }
        });
    }
}
