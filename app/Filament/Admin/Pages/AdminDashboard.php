<?php

namespace App\Filament\Admin\Pages;

use App\Filament\Admin\Widgets\InfoBox;
use App\Filament\Admin\Widgets\PersonalInfo;
use App\Filament\Admin\Widgets\StatsOverview;
use App\Models\Journal;
use Filament\Pages\Page;

class AdminDashboard extends Page
{

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.admin.pages.admin-dashboard';

    protected static ?string $navigationLabel = 'Dashboard';

    protected static ?string $title = 'Dashboard';

    protected static string $routePath = '/dashboard';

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
}
