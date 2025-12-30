<?php

namespace App\Filament\Actions;


use App\Traits\Data;
use Filament\Support\Colors\Color;
use Filament\Tables\Actions\Action;
use Illuminate\Database\Eloquent\Model;

class SubAction extends Action
{
    protected $foreignName = null;
    protected $activeColor=Color::Amber;
    protected $inActiveColor=Color::Slate;
    protected string $buttonIcon = 'heroicon-s-square-3-stack-3d';



    public function foreignName($foreignName): static
    {
        $this->foreignName = $foreignName;
        return $this;
    }

    public function buttonLabel($text): static
    {
        $this->name=ucwords($text);
        return $this;
    }
    public function activeColor($activeColor)
    : static {
        $this->activeColor=$activeColor;
        return $this;
    }

    public function inActiveColor($inAactiveColor): static
    {
        $this->inActiveColor=$inAactiveColor;
        return $this;
    }

    public function buttonIcon($buttonIcon): static
    {
        $this->buttonIcon = $buttonIcon;
        return $this;
    }

    public function run($url)
    : static {

            $foreignName =strtolower(($this->foreignName !==null) ?  $this->foreignName : $this->name);
             $name=  ucwords( ($this->label!==null)? $this->label :$this->name);

            $this->label(fn($record) =>($record->$foreignName->count() > 0) ? $name . ' (' . $record->$foreignName->count() . ')' : $name . ' (0)')
                ->color(fn($record) => ($record->$foreignName->count() > 0) ? $this->activeColor : $this->inActiveColor)
                ->icon($this->buttonIcon)
                ->url($url);
        return $this;
    }

    protected function setUp(): void
    {
        parent::setUp();

    }
}
