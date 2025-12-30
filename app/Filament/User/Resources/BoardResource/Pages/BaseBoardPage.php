<?php

namespace App\Filament\User\Resources\BoardResource\Pages;

use App\Filament\User\Resources\BoardResource;
use Filament\Resources\Pages\Page;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

abstract class BaseBoardPage extends Page
{
    protected static string $resource = BoardResource::class;

    public static function getUrl(array $parameters = [], bool $isAbsolute = true, ?string $panel = null, ?Model $tenant = null): string
    {
        if (!isset($parameters['website_id'])) {
            if ($websiteId = request()->query('website_id')) {
                $parameters['website_id'] = $websiteId;
            } elseif ($record = $parameters['record'] ?? request()->route('record')) {
                $board = is_numeric($record) ? \App\Models\Board::find($record) : $record;
                if ($board && $board->website_id) {
                    $parameters['website_id'] = $board->website_id;
                } else {
                    \Log::warning('BaseBoardPage: Unable to resolve website_id', [
                        'class' => static::class,
                        'record' => $record,
                        'board_id' => $board?->id,
                        'website_id' => $board?->website_id,
                    ]);
                    $parameters['website_id'] = null;
                }
            } else {
                \Log::warning('BaseBoardPage: No record or website_id provided for URL generation', [
                    'class' => static::class,
                    'parameters' => $parameters,
                ]);
                $parameters['website_id'] = null;
            }
        }

        \Log::info('BaseBoardPage: Generating URL for ' . static::class, [
            'parameters' => $parameters,
            'website_id' => $parameters['website_id'] ?? 'not set',
        ]);

        if (!$parameters['website_id']) {
            \Log::error('BaseBoardPage: Missing website_id for route in ' . static::class . ', falling back to index');
            return BoardResource::getUrl('index');
        }

        return parent::getUrl($parameters, $isAbsolute, $panel, $tenant);
    }

    public static function getRecordSubNavigation(Page $page): array
    {
        $record = $page->getRecord();
        $websiteId = $record?->website_id ?? request()->query('website_id');

        \Log::info('BoardResource getRecordSubNavigation', [
            'record_id' => $record?->id,
            'website_id' => $websiteId,
            'page_class' => get_class($page),
        ]);

        if (!$record || !$websiteId) {
            \Log::warning('BoardResource: Missing record or website_id for sub-navigation', [
                'record_id' => $record?->id,
                'website_id' => $websiteId,
            ]);
            return $page->generateNavigationItems([
                EditBoard::class, // Exclude pages requiring website_id
            ]);
        }

        return $page->generateNavigationItems([
            ViewBoard::class,
            EditBoard::class,
            BoardGroup::class,
            BoardMember::class,
            ViewBoardGroup::class,
        ]);
    }
}
