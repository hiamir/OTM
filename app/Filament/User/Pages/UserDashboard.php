<?php

namespace App\Filament\User\Pages;

use App\Filament\User\Resources\JournalResource;
use App\Filament\User\Widgets\InfoBox;
use App\Filament\User\Widgets\PersonalInfo;
use App\Filament\User\Widgets\StatsOverview;
use App\Models\Journal;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Pages\Page;
use Filament\Widgets\AccountWidget;

class UserDashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.user.pages.user-dashboard';

    protected static ?string $navigationLabel = 'Dashboard';

    protected static ?string $title = 'Dashboard';

    protected static string $routePath = '/dashboard';




//    public function getVisibleWidgets(): array
//    {
//        return $this->filterVisibleWidgets($this->getWidgets());
//    }
//
//    public function getColumns(): int | string | array
//    {
//        return 2;
//    }

    protected function getHeaderWidgets(): array
    {
        $widgets=[
            PersonalInfo::class,
            InfoBox::class
        ];
        if(Journal::all()->count() >0){
            $widgets=[
                PersonalInfo::class,
                StatsOverview::class,
            ];
        }

        return $widgets;
    }

//    protected function getHeaderActions(): array
//    {
//        return [
//            Action::make('journal')
//                ->url(JournalResource::getUrl()),
//
//        ];
//    }

}
