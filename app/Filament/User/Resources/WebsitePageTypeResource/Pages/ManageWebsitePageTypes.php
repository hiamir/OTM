<?php

namespace App\Filament\User\Resources\WebsitePageTypeResource\Pages;

use App\Filament\User\Resources\WebsitePageTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageWebsitePageTypes extends ManageRecords
{
    protected static string $resource = WebsitePageTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->modalWidth('lg')->mutateFormDataUsing(function($data){
                $data['name']=ucwords($data['name']);
                return $data;
            }),
        ];
    }
}
