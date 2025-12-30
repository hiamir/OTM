<?php

namespace App\Filament\User\Resources\BoardResource\Pages;

use App\Filament\User\Resources\BoardResource;
use App\Filament\User\Resources\WebsiteResource;
use App\Models\Website;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class EditBoard extends EditRecord
{
    protected static string $resource = BoardResource::class;

    protected bool $isWebsiteIdValid = true;
    protected ?string $invalidWebsiteMessage = null;

    /**
     * Override getUrl to ensure website_id is appended.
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
     * Define breadcrumbs with website_id.
     */
    public function getBreadcrumbs(): array
    {
        $websiteId = request()->query('website_id');
        $board = $this->record;
        $breadcrumbs = [];

        $breadcrumbs[WebsiteResource::getUrl('index')] = 'Domains';

        if (!$this->isWebsiteIdValid) {
            return $breadcrumbs;
        }

        if ($websiteId && ($website = Website::find($websiteId))) {
            $websiteUrl = WebsiteResource::getUrl('view', ['record' => $websiteId]);
            $breadcrumbs[$websiteUrl] = $website->name ?? 'Website';
        } else {
            $breadcrumbs[] = 'Website';
        }

        $breadcrumbs[BoardResource::getUrl('index', ['website_id' => $websiteId])] = 'Boards';

        if ($board) {
            $breadcrumbs[BoardResource::getUrl('edit', ['record' => $board->id, 'website_id' => $websiteId])] = $board->name ?? 'Board';
        }

        $breadcrumbs[] = 'Edit Board';

        return $breadcrumbs;
    }

    /**
     * Mount the page and validate website_id.
     */
    public function mount(int|string $record): void
    {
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

        Log::info('EditBoard mounted', [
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
     * Define form actions based on website_id validity.
     */
    protected function getFormActions(): array
    {
        return $this->isWebsiteIdValid ? parent::getFormActions() : [];
    }

    /**
     * Mutate form data before filling.
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (!$this->isWebsiteIdValid) {
            return $data;
        }

        $data['roles'] = $this->record->roles->pluck('id')->toArray();
        $data['website_id'] = request()->query('website_id') ?? $this->record->website_id;

        Log::info('Mutating form data before fill', ['data' => $data]);

        return $data;
    }

    /**
     * Mutate form data before saving.
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $websiteId = $data['website_id'] ?? request()->query('website_id') ?? $this->record->website_id;

        if (empty($websiteId) || !Website::where('id', $websiteId)->exists()) {
            Notification::make()
                ->title('Invalid Website ID')
                ->body('Cannot save: The website ID is missing or invalid.')
                ->danger()
                ->persistent()
                ->send();
            $this->halt();
        }

        $data['website_id'] = $websiteId;

        Log::info('Mutating form data before save', ['data' => $data]);

        return $data;
    }

    /**
     * Handle record update with explicit website_id and roles.
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        Log::info('Updating board record', ['record_id' => $record->id, 'data' => $data]);

        // Update fillable attributes
        $record->update([
            'name' => $data['name'] ?? $record->name,
            'website_id' => $data['website_id'],
        ]);

        // Sync roles if present
        if (isset($data['roles'])) {
            $record->roles()->sync($data['roles']);
        }

        Log::info('Board record updated', ['record' => $record->toArray()]);

        return $record;
    }

    /**
     * Define sub-navigation with website_id.
     */
    public static function getRecordSubNavigation(\Filament\Resources\Pages\Page $page): array
    {
        $websiteId = request()->query('website_id');
        return $page->generateNavigationItems([
            ViewBoard::class => ['website_id' => $websiteId],
            self::class => ['website_id' => $websiteId],
            BoardGroup::class => ['website_id' => $websiteId],
            BoardSubGroup::class => ['website_id' => $websiteId],
            BoardGroupMember::class => ['website_id' => $websiteId],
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

    /**
     * Define forms for all cases.
     */
    protected function getForms(): array
    {
        return [
            'form' => $this->form(
                static::getResource()::form(
                    $this->makeForm()
                        ->operation('edit')
                        ->model($this->getRecord())
                        ->statePath($this->getFormStatePath())
                        ->columns($this->hasInlineLabels() ? 1 : 2)
                        ->inlineLabel($this->hasInlineLabels())
                )
            ),
        ];
    }
}
