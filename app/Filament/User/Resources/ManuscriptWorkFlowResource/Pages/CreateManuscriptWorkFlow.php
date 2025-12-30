<?php

namespace App\Filament\User\Resources\ManuscriptWorkFlowResource\Pages;

use App\Filament\User\Resources\ManuscriptWorkFlowResource;
use App\Models\ManuscriptProgressSchemaHasCategoryGroup;
use App\Models\ManuscriptWorkFlow;
use App\Models\ManuscriptWorkFlowTask;
use App\Models\TaskStatus;
use App\Traits\Helper;
use Carbon\Carbon;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CreateManuscriptWorkFlow extends CreateRecord
{
    protected static string $resource = ManuscriptWorkFlowResource::class;

    protected  $newRecord;
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['status_id'] = TaskStatus::where('slug', '=', 'new')->first()->id;
        $data['created_by'] = auth()->user()->id;
        $data['updated_by'] = auth()->user()->id;
        return $data;
    }

    protected function handleRecordCreation(array $data): Model
    {
        try {
            DB::transaction(
                function () use($data){
                    $this->newRecord = parent::handleRecordCreation($data);
                    if ($this->newRecord) {
                        $workflow = ManuscriptWorkFlow::with('tasks')->where('id', '=',  $this->newRecord->id)->first();
                        $phases=(ManuscriptProgressSchemaHasCategoryGroup::orderBy('order','ASC')->where('manuscript_progress_schema_id', $this->newRecord->manuscript_schema_id)->pluck('manuscript_progress_type_category_group_id')->toArray());
                        foreach ($phases as $phase){
                            $newTask=new ManuscriptWorkFlowTask();
                            $newTask->workflow_id=$this->newRecord->id;
                            $newTask->category_group_id=strval($phase);
                            $newTask->status_id=1;
                            $newTask->user_id=Auth::user()->id;
                            $newTask->created_by=Auth::user()->id;
                            $newTask->updated_by=Auth::user()->id;
                            $newTask->planned_start_date=$this->newRecord->planned_start_date;
                            $newTask->planned_end_date=$this->newRecord->planned_end_date;
                            $newTask->save();
                        }
                    }

                });

        } catch (\Exception $e) {
            DB::rollBack();
            Helper::errorNotification($e->getMessage());
        }
        return $this->newRecord;
    }

    protected function getRedirectUrl(): string
    {
        return ManuscriptWorkFlowResource::getUrl();
    }

}
