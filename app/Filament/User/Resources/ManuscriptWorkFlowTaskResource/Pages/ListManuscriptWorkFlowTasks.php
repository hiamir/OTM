<?php

namespace App\Filament\User\Resources\ManuscriptWorkFlowTaskResource\Pages;

use App\Filament\Actions\BackAction;
use App\Filament\User\Resources\DepartmentDataResource;
use App\Filament\User\Resources\ManuscriptWorkFlowTaskResource;
use App\Traits\Data;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Colors\Color;

class ListManuscriptWorkFlowTasks extends ListRecords
{
    protected static string $resource = ManuscriptWorkFlowTaskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('New Task')->url(fn(): string => Data::TaskUrl('create')),


            BackAction::make('Back')->redirectUrl(name: 'Workflow', url: Data::WorkflowUrl('index'))

        ];
    }
}
