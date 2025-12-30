<?php

namespace App\Filament\User\Resources\AuthorResource\Pages;

use App\Filament\Sharing\Resources\UserResource;
use App\Filament\Sharing\Resources\UserResource\Pages\CreateUser;
use App\Filament\User\Resources\AuthorResource;
use App\Models\User;
use App\Traits\Helper;
use App\Traits\Run;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class CreateAuthor extends CreateRecord
{
    use Run;
    protected static string $resource = AuthorResource::class;
    protected $email;
    protected $password;
    protected Model $create;


    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_name'] = strtolower($data['user_name']);
        $data['first_name'] = ucwords($data['first_name']);
        $data['last_name'] = ucwords($data['last_name']);
        $data['email'] = strtolower($data['email']);

        $this->email = $data['email'];
        $this->password = Helper::random_password();

        $data['password'] = Hash::make($this->password);
        return $data;
    }

    protected function handleRecordCreation(array $data)
    : Model {

        $this->create=$this->createUser(model:new User(),data:$this->form->getState(),randomPassword:Helper::random_password());

        return $this->create;
    }




    protected function getRedirectUrl()
    : string {
        return AuthorResource::getUrl();
    }

}
