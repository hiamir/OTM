<?php

namespace App\Filament\User\Resources\ManuscriptWorkFlowResource\Pages;

use App\Filament\User\Resources\ManuscriptWorkFlowResource;
use App\Models\TaskStatus;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;

class EditManuscriptWorkFlow extends EditRecord
{
    protected static string $resource = ManuscriptWorkFlowResource::class;

    public static function canAccess(array $parameters = []): bool
    {
        $isSuperUser = in_array('Super User', auth()->user()->roles->pluck('name')->toArray());
        if ($isSuperUser) {
            return true;
        } else {
            return ($isSuperUser && $parameters['record']->isCompleted === true);
        }

    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return ManuscriptWorkFlowResource::getUrl();
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $status_slug=TaskStatus::find($data['status_id'])->slug;
        if($status_slug!=='done'){
            $data['isCompleted']=false;
        }else{
            $data['isCompleted']=   ($data['isCompleted'])?true:false;
        }

//       $data['isCompleted']=($status_slug!=='done')?false:true;
        return $data;
    }

    protected function getSaveFormAction(): Action
    {
        return Action::make('edit')
            ->action(fn() => $this->save())
            ->requiresConfirmation($this->data['isCompleted'])
            ->modalIcon('heroicon-o-trash')
            ->label('Save changes')
            ->modalDescription(fn() => ($this->data['isCompleted']) ? 'You are in the process of finalizing this manuscript. No other changes can be made after this request. Are you sure you want to do this?' : null);
    }

}
