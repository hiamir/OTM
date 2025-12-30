<?php

namespace App\Filament\User\Resources\DecisionResource\Pages;

use App\Filament\User\Resources\DecisionResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageDecisions extends ManageRecords
{
    protected static string $resource = DecisionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->mutateFormDataUsing(function ($data) {
                    $data['name'] = ucwords(strtolower($data['name']));
                    $data['past_tense'] = ucwords(strtolower($data['past_tense']));
                    return $data;
                })
                ->modalWidth('md')->closeModalByClickingAway(false),
        ];
    }
}
