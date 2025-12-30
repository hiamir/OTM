<?php

namespace App\Filament\Actions;


use Filament\Actions\Action;
use Filament\Support\Colors\Color;

class BackAction extends Action
{

    public function redirectUrl($name, $url)
    {
        $this->label('Back to ' . ucwords($name));
        $this->color(Color::Slate);
        $this->icon('heroicon-s-arrow-uturn-left');
        $this->url(fn($record): string => $url);
        return $this;
    }

    protected function setUp(): void
    {
        parent::setUp();

    }
}
