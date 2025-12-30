<?php

namespace App\Traits\Sharing\User;

use App\Filament\Sharing\Resources\UserResource;
use App\Traits\Helper;
use Filament\Actions\DeleteAction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

trait EditUser
{
    protected static Model $userModel;
//    protected static string $resource = UserResource::class;
//
//    protected Model $user;



    public static function data(array $data): array
    {
        $data['user_name'] = strtolower($data['user_name']);
        $data['first_name'] = ucwords($data['first_name']);
        $data['last_name'] = ucwords($data['last_name']);
        $data['email'] = strtolower($data['email']);
        return $data;
    }

  public static function update(Model $record, array $data): Model
    {
        self::$userModel = $record;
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
                    Helper::successNotification($record->full_name . " was updated");

                    self::$userModel = $record;
                });
        } catch (\Exception $e) {
            DB::rollBack();
            Helper::errorNotification($e->getMessage());

        }
        return self::$userModel;
    }


}
