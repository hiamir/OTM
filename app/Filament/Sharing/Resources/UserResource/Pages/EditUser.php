<?php

namespace App\Filament\Sharing\Resources\UserResource\Pages;

use App\Filament\Sharing\Resources\UserResource;
use App\Mail\PasswordMail;
use App\Traits\Helper;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected Model $user;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['user_name'] = strtolower($data['user_name']);
        $data['first_name'] = ucwords($data['first_name']);
        $data['last_name'] = ucwords($data['last_name']);
        $data['email'] = strtolower($data['email']);
        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $this->user = $record;
        $isVerificationRequired = $record->email !== $data['email'];

        try {
            DB::transaction(
                function () use ($data, $record, $isVerificationRequired) {

                    if ($isVerificationRequired) {

                        $record->update($data);
                        $record->email_verified_at = null;
                        $record->save();
                        Helper::verifyEmailNotification($record);
                    }
                    $record->update($data);
                    Helper::successNotification($record->name . " was updated");

                    $this->user = $record;
                });
        } catch (\Exception $e) {
            DB::rollBack();
            Helper::errorNotification($e->getMessage());

        }
        return $this->user;
    }

        protected function getRedirectUrl()
        : string {
                return UserResource::getUrl();
        }
}
