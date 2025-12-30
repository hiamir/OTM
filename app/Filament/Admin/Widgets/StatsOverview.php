<?php

namespace App\Filament\Admin\Widgets;

use App\Filament\User\Resources\JournalResource;
use App\Models\Journal;
use App\Models\Manuscript;
use Filament\Forms\Components\Section;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
//        if (auth()->user()->hasRole('Manager')) {
//            if (Journal::all()->count() > 0) {
//                return [
//                    Stat::make('New manuscripts', Manuscript::all()->count())
//                        ->description('10 manuscript increase since last month')
//                        ->descriptionIcon('heroicon-m-arrow-trending-up')
//                        ->url(JournalResource::getUrl())
//                        ->extraAttributes(['class' => 'hover:bg-gray-300'])
//                        ->color('success'),
//                    Stat::make('Bounce rate', '21%')
//                        ->description('7% increase')
//                        ->descriptionIcon('heroicon-m-arrow-trending-down')
//                        ->color('danger'),
//                    Stat::make('Average time on page', '3:12')
//                        ->description('3% increase')
//                        ->descriptionIcon('heroicon-m-arrow-trending-up')
//                        ->color('success'),
//                ];
//            }

//        }
        return [];
    }
}
