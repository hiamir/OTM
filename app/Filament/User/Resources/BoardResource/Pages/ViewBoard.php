<?php

namespace App\Filament\User\Resources\BoardResource\Pages;

use App\Filament\User\Resources\BoardResource;
use App\Filament\User\Resources\WebsiteResource;
use App\Models\Website;
use Filament\Actions;
use Filament\Forms\Components\Placeholder;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class ViewBoard extends ViewRecord
{
    protected static string $resource = BoardResource::class;

    protected ?string $invalidWebsiteMessage = null;

    /**
     * Override getUrl to ensure website_id is appended to all URLs.
     */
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

    /**
     * Mount the page and handle website_id validation.
     */
    public function mount($record): void
    {
        parent::mount($record);

        $websiteId = request()->query('website_id');

        if (empty($websiteId)) {
            $this->invalidWebsiteMessage = 'Website ID is missing or empty.';
            $this->sendNotification();
            redirect()->to(WebsiteResource::getUrl('index'));
        } elseif (!Website::where('id', $websiteId)->exists()) {
            $this->invalidWebsiteMessage = 'The provided Website ID is invalid.';
            $this->sendNotification();
            redirect()->to(WebsiteResource::getUrl('index'));
        }

        Log::info('ViewBoard mounted', [
            'record_id' => $this->record->id ?? 'null',
            'website_id' => $websiteId,
            'is_valid' => $this->isWebsiteIdValid(),
        ]);
    }

    /**
     * Send notification for invalid website_id.
     */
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

    /**
     * Fill form only if website_id is valid.
     */
    protected function fillForm(): void
    {
        if (! $this->isWebsiteIdValid()) {
            return;
        }

        $this->fillFormWithDataAndCallHooks($this->getRecord());
    }

    /**
     * Define forms based on website_id validity.
     */
    protected function getForms(): array
    {
        if (! $this->isWebsiteIdValid()) {
            return [
                'form' => $this->form(
                    $this->makeForm()
                        ->schema([
                            Placeholder::make('invalid_website')
                                ->content($this->invalidWebsiteMessage ?? 'Invalid website ID.')
                                ->columnSpanFull()
                                ->extraAttributes(['class' => 'text-red-600 font-medium']),
                        ])
                        ->statePath($this->getFormStatePath())
                ),
            ];
        }

        return [
            'form' => $this->form(
                static::getResource()::form(
                    $this->makeForm()
                        ->operation('view')
                        ->disabled()
                        ->model($this->getRecord())
                        ->statePath($this->getFormStatePath())
                        ->columns($this->hasInlineLabels() ? 1 : 2)
                        ->inlineLabel($this->hasInlineLabels())
                )
            ),
        ];
    }

    /**
     * Define table for displaying board data.
     */
    public function table(Table $table): ?Table
    {
        if (! $this->isWebsiteIdValid()) {
            return $table
                ->columns([
                    TextColumn::make('error')
                        ->label('Error')
                        ->getStateUsing(fn () => $this->invalidWebsiteMessage)
                        ->wrap()
                        ->extraAttributes(['class' => 'text-red-600 font-medium']),
                ])
                ->query(\App\Models\Board::where('id', 0)) // Prevent data
                ->emptyStateHeading('Invalid Website ID')
                ->emptyStateDescription($this->invalidWebsiteMessage)
                ->headerActions([])
                ->actions([])
                ->bulkActions([]);
        }

        return $table
            ->query(\App\Models\Board::where('website_id', request()->query('website_id')))
            ->columns([
                TextColumn::make('name')->label('Board Name'),
                TextColumn::make('created_at')->label('Created At')->dateTime(),
                // Add other columns as needed
            ])
            ->actions([
                Actions\Action::make('view')
                    ->url(fn ($record) => BoardResource::getUrl('view', [
                        'record' => $record->id,
                        'website_id' => request()->query('website_id'),
                    ])),
            ])
            ->headerActions([
                Actions\Action::make('back_to_boards')
                    ->label('Back to Boards')
                    ->icon('heroicon-o-arrow-left')
                    ->url(fn () => BoardResource::getUrl('index', [
                        'website_id' => request()->query('website_id'),
                    ])),
            ])
            ->bulkActions([]);
    }

    /**
     * Define header actions.
     */
    protected function getHeaderActions(): array
    {
        if (! $this->isWebsiteIdValid()) {
            return [
                Actions\Action::make('back_to_websites')
                    ->label('Back to Domains')
                    ->icon('heroicon-o-arrow-left')
                    ->url(fn () => WebsiteResource::getUrl('index')),
            ];
        }

        return [
            Actions\Action::make('back_to_boards')
                ->label('Back to Boards')
                ->icon('heroicon-o-arrow-left')
                ->url(fn () => BoardResource::getUrl('index', [
                    'website_id' => request()->query('website_id'),
                ])),
        ];
    }

    /**
     * Define breadcrumbs with website_id.
     */
    public function getBreadcrumbs(): array
    {
        $breadcrumbs = [
            WebsiteResource::getUrl('index') => 'Domains',
        ];

        if (! $this->isWebsiteIdValid()) {
            return $breadcrumbs;
        }

        $websiteId = request()->query('website_id');

        if ($website = Website::find($websiteId)) {
            $breadcrumbs[WebsiteResource::getUrl('view', ['record' => $websiteId])] = $website->name ?? 'Website';
        }

        $breadcrumbs[BoardResource::getUrl('index', ['website_id' => $websiteId])] = 'Boards';
        $breadcrumbs[BoardResource::getUrl('view', ['record' => $this->record->id, 'website_id' => $websiteId])] = $this->record->name ?? 'Board';
        $breadcrumbs[] = 'View Board';

        return $breadcrumbs;
    }

    /**
     * Define sub-navigation with website_id.
     */
    public static function getRecordSubNavigation(\Filament\Resources\Pages\Page $page): array
    {
        $websiteId = request()->query('website_id');

        return $page->generateNavigationItems([
            self::class => ['website_id' => $websiteId],
            BoardGroup::class => ['website_id' => $websiteId],
            BoardSubGroup::class => ['website_id' => $websiteId],
            BoardGroupMember::class => ['website_id' => $websiteId],
        ]);
    }
}
