<?php

namespace App\Filament\Admin\Resources\StateResource\Pages;

use App\Filament\Actions\BackAction;
use App\Filament\Admin\Resources\StateResource;
use App\Models\Country;
use App\Traits\Breadcrumbs;
use App\Traits\Data;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Colors\Color;
use Illuminate\Support\Facades\Redirect;

class ListStates extends ListRecords
{
    use Breadcrumbs;

    protected static string $resource = StateResource::class;

//    public function getSubheading()
//    : string|null
//    {
//        $country=Country::find(Data::getParameter('countryID'));
//        return 'Listing States for '.$country->name;
//    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->url(fn(): string => Data::StateUrl('create')),
            BackAction::make('Back')->redirectUrl(name: 'Countries', url: Data::CountryUrl('index'))

        ];
    }


}
