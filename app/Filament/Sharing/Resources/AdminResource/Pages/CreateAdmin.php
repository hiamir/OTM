<?php

namespace App\Filament\Sharing\Resources\AdminResource\Pages;

use App\Filament\Sharing\Resources\AdminResource;
use App\Models\Admin;
use App\Traits\Helper;
use App\Traits\Run;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class CreateAdmin extends CreateRecord
{
    use Run;

    protected static string $resource = AdminResource::class;
    protected $email;
    protected $password;
    protected Model $createAdmin;

    public static function getRoutePrefix(): string
    {
        return 'admin'; // This should match what you want in your route
    }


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

    protected function handleRecordCreation(array $data): Model
    {

        $this->create = $this->createUser(model: new Admin(), data: $this->form->getState(), randomPassword: Helper::random_password());
        return $this->create;
    }


    protected function getRedirectUrl(): string
    {
        return AdminResource::getUrl('index');
    }


}
