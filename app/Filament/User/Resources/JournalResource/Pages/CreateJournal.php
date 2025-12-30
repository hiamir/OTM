<?php

namespace App\Filament\User\Resources\JournalResource\Pages;

use App\Filament\User\Resources\JournalResource;
use App\Models\Journal;
use App\Traits\Helper;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Exceptions\Halt;
use Filament\Support\Facades\FilamentView;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use function Filament\Support\is_app_url;

class CreateJournal extends CreateRecord
{
    protected static bool $canCreateAnother = false;

    protected static string $resource = JournalResource::class;

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'New journal created';
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (Journal::all()->count() === 0) {
            $data['name'] = ucwords($data['name']);
            if (!Auth::user()->hasRole(['Super User']) ) {
                $data['user_id'] = null;
            }
            return $data;
        }
        return [];
    }

    public function create(bool $another = false): void
    {
        if (Journal::all()->count() === 0 && Auth::user()->hasRole( __('auth.roles.super_user.name'))) {
            $this->authorizeAccess();

            try {
                $this->callHook('beforeValidate');

                $data = $this->form->getState();

                $this->callHook('afterValidate');

                $data = $this->mutateFormDataBeforeCreate($data);

                $this->callHook('beforeCreate');

                $this->record = $this->handleRecordCreation($data);

                $this->form->model($this->getRecord())->saveRelationships();

                $this->callHook('afterCreate');
            } catch (Halt $exception) {
                return;
            }

            $this->rememberData();

            $this->getCreatedNotification()?->send();

            if ($another) {
                // Ensure that the form record is anonymized so that relationships aren't loaded.
                $this->form->model($this->getRecord()::class);
                $this->record = null;

                $this->fillForm();

                return;
            }

            $redirectUrl = $this->getRedirectUrl();

            $this->redirect($redirectUrl, navigate: FilamentView::hasSpaMode() && is_app_url($redirectUrl));
        }else{

            $this->redirect(JournalResource::getUrl());
            Helper::errorNotification('You do not have permission to create Journal, please contact administrator');
        }
    }

}
