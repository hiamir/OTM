<?php

namespace App\Filament\Pages;

use Filament\Pages\SimplePage;

class InvalidWebsite extends SimplePage
{
    protected static string $view = 'filament.user.pages.invalid-website';

    public function getHeading(): string
    {
        return __('Invalid Website');
    }

    public function getTitle(): string
    {
        return __('Invalid Website');
    }

    protected static ?string $navigationIcon = 'heroicon-o-exclamation-triangle';
}
