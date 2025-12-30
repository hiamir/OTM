<?php

namespace App\Filament\User\Resources\AuthorResource\Pages;



use App\Filament\Sharing\Resources\UserResource;
use App\Filament\Sharing\Resources\UserResource\Pages\EditUser;
use App\Filament\User\Resources\AuthorResource;
use App\Traits\Helper;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Traits\Sharing\User\EditUser as SharingEditUser;

class EditAuthor extends EditRecord
{
    use SharingEditUser;
    protected static string $resource = AuthorResource::class;

    protected Model $user;

    protected function getHeaderActions(): array
    {
        return [
           DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return SharingEditUser::data($data);
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
       return SharingEditUser::update($record, $data);
    }

    protected function getRedirectUrl()
    : string {
        return AuthorResource::getUrl();
    }
}
