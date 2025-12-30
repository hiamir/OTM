<?php

namespace App\Filament\User\Resources\WebsiteAccessPolicyResource\Pages;

use App\Filament\Actions\BackAction;
use App\Filament\User\Resources\WebsiteAccessPolicyResource;
use App\Traits\Data;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageWebsiteAccessPolicies extends ManageRecords
{
    protected static string $resource = WebsiteAccessPolicyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->modalWidth('lg'),
             BackAction::make('Back')->redirectUrl(name: 'websites', url: Data::websiteUrl('index'))
        ];
    }
}
