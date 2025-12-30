<?php

namespace App\Filament\User\Resources\ManuscriptWorkFlowTaskResource\Pages;

use App\Filament\User\Resources\ManuscriptWorkFlowTaskResource;
use App\Models\Manuscript;
use App\Models\ManuscriptWorkFlow;
use App\Models\TaskStatus;
use App\Traits\Data;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Contracts\Support\Htmlable;

class CreateManuscriptWorkFlowTask extends CreateRecord
{
    protected static string $resource = ManuscriptWorkFlowTaskResource::class;

    public function getTitle(): string|Htmlable
    {
        return 'Create Task';
    }

    public function getSubheading(): string|Htmlable|null
    {
        $workflow = ManuscriptWorkFlow::find(Data::getParameter('workflowID'));
        return ($workflow !== null) ? Manuscript::find($workflow->manuscript_id)->title : null;


    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['workflow_id'] = Data::getParameter('workflowID');
        $data['user_id']=auth()->user()->id;
        $data['status_id'] = TaskStatus::where('slug', '=', 'new')->first()->id;
        $data['created_by'] = auth()->user()->id;
        $data['updated_by'] = auth()->user()->id;
        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return ManuscriptWorkFlowTaskResource::getUrl();
    }

}
