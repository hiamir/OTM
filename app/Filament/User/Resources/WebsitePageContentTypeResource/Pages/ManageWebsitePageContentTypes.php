<?php

namespace App\Filament\User\Resources\WebsitePageContentTypeResource\Pages;

use App\Filament\User\Resources\WebsitePageContentTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageWebsitePageContentTypes extends ManageRecords
{
    protected static string $resource = WebsitePageContentTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->modalWidth('lg')
                ->closeModalByClickingAway(false)
                ->mutateFormDataUsing(function($data){
                    $data['name']=ucwords($data['name']);
                    return $data;
                }),
        ];
    }
}
