<?php

namespace App\Filament\Central\Resources\TenantResource\Pages;

use App\Filament\Central\Resources\TenantResource;
use App\Mail\PasswordMail;
use App\Models\Admin;
use App\Models\Journal;
use App\Models\Tenant;
use App\Models\User;
use App\Traits\Helper;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Uid\Ulid;

class ManageTenants extends ManageRecords
{
    protected static string $resource = TenantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->closeModalByClickingAway(false)
                ->createAnother(false)
                ->modalWidth('md')
                ->action(function ($record, $data) {

                    try {
                        $this->validate();
                        DB::transaction(
                            function () use ($data) {


                                if ($data['id'] !== null && ucwords($data['first_name']) && ucwords($data['last_name']) && $data['email'] !== null && $data['dbName']) {
                                    $tenantName = strtolower($data['id']);
                                    $tenant = Tenant::create(['id' => $tenantName, 'tenancy_db_name' => $data['dbName']]);
                                    $tenant->domains()->create(['domain' => $tenantName . '.localhost']);
                                    $tenant = Tenant::find($data['id']);

                                    tenancy()->initialize($tenant);
                                    Artisan::call('tenants:seed --tenants=' . $tenantName);
                                    $identifier = Helper::generateRandomNumber();
                                    $password = Helper::random_password();
                                    $hashed_password=Hash::make($password);

                                    $admin = Admin::create([
                                        "identifier" => $identifier,
                                        "user_name" => 'admin-' . $identifier,
                                        "first_name" => ucwords($data['first_name']),
                                        "last_name" => ucwords($data['last_name']),
                                        "email" => $data['email'],
                                        "password" => $hashed_password,
                                        'country_id' => $data['country_id'],
                                        'email_verified_at' => NULL,
                                        "created_at" => now(),
                                        "updated_at" => now()
                                    ]);
                                    $admin->assignRole('Moderator');
                                    Mail::to($data['email'])->send(new PasswordMail('admin', $password));

                                    $identifier = Helper::generateRandomNumber();
                                    $password = Helper::random_password();
                                    $hashed_password=Hash::make($password);
                                    $user = User::create([
                                        "identifier" => $identifier,
                                        "user_name" => 'user-' . $identifier,
                                        "first_name" => ucwords($data['first_name']),
                                        "last_name" => ucwords($data['last_name']),
                                        "email" => $data['email'],
                                        "password" => $hashed_password,
                                        'country_id' => $data['country_id'],
                                        'email_verified_at' => NULL,
                                        "created_at" => now(),
                                        "updated_at" => now()
                                    ]);
                                    $user->assignRole('Owner');

                                    Mail::to($data['email'])->send(new PasswordMail('user', $password));
                                    tenancy()->end();
                                    Helper::successNotification('New Tenant', 'Tenant ' . $data['id'] . ' was added');
                                } else {
                                    Helper::warningNotification('No Change', 'No data was altered');
                                }
                            });
                    } catch (\Exception $e) {
                        DB::rollBack();
                        Helper::errorNotification($e->getMessage());
                    }

                })->mutateFormDataUsing(function (array $data) {
                    $data['dbName'] = (strtolower('tenant-' . Ulid::generate(now())));
                    return $data;
                })

        ];
    }


}
