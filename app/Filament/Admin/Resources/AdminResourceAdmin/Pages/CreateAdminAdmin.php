<?php

namespace App\Filament\Admin\Resources\AdminResourceAdmin\Pages;

use App\Filament\Admin\Resources\AdminResourceAdmin;
use App\Filament\Sharing\Resources\AdminResource\Pages\CreateAdmin;
use App\Mail\ReverifyEmail;
use App\Models\Admin;
use App\Traits\Helper;
use DanHarrin\LivewireRateLimiting\WithRateLimiting;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;


class CreateAdminAdmin extends CreateAdmin
{
//    use WithRateLimiting;
//
//    protected static string $resource = AdminResourceAdmin::class;
//
//    public Model $admin;
//
//    protected function handleRecordCreation(array $data): Model
//    {
//        $this->admin = new Admin();
//        $data['name']=ucfirst($data['name']);
//        $data['email']=strtolower($data['email']);
//        $data['password']=Helper::random_password();
//        try {
//            DB::transaction(
//                function () use ($data) {
//                    $user = Admin::create($data);
//                    $user->assignRole(__('auth.roles.admin.name'));
//                    Helper::successNotification("Admin ".$user->name." was created");
//                    Helper::verifyEmailNotification($user);
//                    $this->admin = $user;
//                });
//        } catch (\Exception $e) {
//            DB::rollBack();
//            Helper::errorNotification($e->getMessage());
//
//        }
//        return $this->admin;
//    }
//
//    protected function getCreateFormAction(): Action
//    {
//        return parent::getCreateFormAction()->extraAttributes(['type' => 'button', 'wire:click' => 'create']);
//    }
//
//    protected function getCreatedNotification(): ?Notification
//    {
//       return null;
//    }
//
//    protected function getRedirectUrl(): string
//    {
//        return AdminResourceAdmin::getUrl();
//    }
}
