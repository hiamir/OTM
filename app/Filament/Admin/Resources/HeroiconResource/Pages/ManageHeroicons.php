<?php

namespace App\Filament\Admin\Resources\HeroiconResource\Pages;

use App\Filament\Admin\Resources\HeroiconResource;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Database\Eloquent\Builder;

class ManageHeroicons extends ManageRecords
{
    protected static string $resource = HeroiconResource::class;

    public function getTabs(): array
    {
        return [

            'Solid' => Tab::make()
                ->modifyQueryUsing(fn (Builder $query) => $query->select('id','name','icon_solid')),
            'Outline' => Tab::make()
                ->modifyQueryUsing(fn (Builder $query) => $query->select('id','name','icon_outline')),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->modalWidth('md')
            ->mutateFormDataUsing(function($data){
                $data['icon_solid']='heroicon-s-'.$data['name'];
                $data['icon_outline']='heroicon-o-'.$data['name'];
                return $data;
            }),
        ];
    }
}
