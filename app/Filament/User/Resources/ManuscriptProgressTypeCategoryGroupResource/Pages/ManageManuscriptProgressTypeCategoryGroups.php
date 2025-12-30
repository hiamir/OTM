<?php

namespace App\Filament\User\Resources\ManuscriptProgressTypeCategoryGroupResource\Pages;

use App\Filament\User\Resources\ManuscriptProgressTypeCategoryGroupResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Support\Str;

class ManageManuscriptProgressTypeCategoryGroups extends ManageRecords
{
    protected static string $resource = ManuscriptProgressTypeCategoryGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->mutateFormDataUsing(function($data){
               $data['slug']=Str::slug($data['name']);
               return $data;
            })->modalWidth('md')->modelLabel('Category group')->closeModalByClickingAway(false),
        ];
    }


}
