<?php

namespace App\Filament\Sharing\Resources\UserResource\Pages;

use App\Filament\Sharing\Resources\UserResource;
use App\Mail\PasswordMail;
use App\Models\User;
use App\Traits\Helper;
use App\Traits\Run;
use Filament\Facades\Filament;
use Filament\Notifications\Auth\VerifyEmail;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class CreateUser extends CreateRecord
{
	use Run;
    protected static string $resource = UserResource::class;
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
            return UserResource::getUrl();
    }


}
