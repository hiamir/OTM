<?php

namespace App\Filament\Sharing\Resources\AdminResource\Pages;

use App\Filament\Sharing\Resources\AdminResource;
use App\Traits\Helper;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class EditAdmin extends EditRecord
{
    protected static string $resource = AdminResource::class;

    protected Model $admin;

    protected function getHeaderActions(): array
    {
        return [
//            AuthSubmit::make('Change Password')
//                ->fields([
//                    Password::make('password')
//                        ->prefixIcon('heroicon-m-ellipsis-horizontal-circle')
//                        ->copyable()
//                        ->copyIconColor(Color::Slate)
//                        ->reGeneratePassword()
//                        ->generatePasswordUsing(fn() => Helper::random_password())
////                        ->regeneratePasswordIcon('heroicon-m-arrow-path')
//                        ->regeneratePasswordIconColor('success')
//                        ->regeneratePasswordTooltip('Generate new password')
//                        ->notifyOnPasswordRegenerate(false)
//                        ->password()
//                        ->required()
//                        ->rules([
//                            fn(Get $get, $record): Closure => function (string $attribute, $value, Closure $fail) use ($get) {
//                                if (!Auth::user()->hasRole(['Super Admin'])) {
//                                    if (strcmp($get('current_password'), $value) === 0) {
//                                        $fail('Both the new password and the current password are the same');
//                                        Notification::make()
//                                            ->title('Same current password!')
//                                            ->danger()
//                                            ->send();
//                                    }
//                                }
//                            }
//                        ])
//                        ->regex('/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{6,}$/')
//                        ->confirmed()
//                        ->autocomplete(false)
//                        ->maxLength(255),
//
//                    Password::make('password_confirmation')
//                        ->prefixIcon('heroicon-m-check-circle')
//                        ->password()
//                        ->required()
//                        ->required(fn(string $operation): bool => $operation === 'create')
//                        ->autocomplete(false)
//                        ->maxLength(255),
//
////
//                ])->run()
//                ->formWidth('2xl')
//                ->formIcon('heroicon-m-key')
//                ->formHeading('New Password')
//                ->formDescription('Please verify your password in order to make changes')
//                ->action(function (Action $action, Model $record, array $data) {
//                    $admin = Admin::find($record->id);
//                    if (array_key_exists('current_password', $data) && array_key_exists('password', $data)) {
//                        if (!Auth::user()->hasRole(['Super Admin'])) {
//                            if (strcmp($data['current_password'], $data['password']) === 0) {
//                                Helper::dangerNotification('New Password cannot be same as your current password.');
//                                $this->halt();
//                            }
//                        } else {
//                            try {
//                                DB::transaction(function () use ($admin, $data) {
//                                    $admin->password = Hash::make($data['password']);
//                                    $admin->save();
//                                    Helper::successNotification('Password changed for <span class="italic">"' . $admin->name . '"</span>');
//                                });
//                            } catch (\Exception $e) {
//                                DB::rollBack();
//                                Helper::errorNotification($e);
//                            }
//                        }
//                    }
//
//
//                }),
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
        $this->admin = $record;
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

                    $this->admin = $record;
                });
        } catch (\Exception $e) {
            DB::rollBack();
            Helper::errorNotification($e->getMessage());

        }
        return $this->admin;
    }


    protected function getRedirectUrl(): string
    {
        return AdminResource::getUrl();
    }
}
