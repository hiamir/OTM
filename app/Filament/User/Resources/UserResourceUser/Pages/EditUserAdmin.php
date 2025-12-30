<?php

namespace App\Filament\User\Resources\UserResourceUser\Pages;



use App\Filament\Sharing\Resources\UserResource\Pages\EditUser;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;

class EditUserAdmin extends EditUser
{
    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
            // ...
        ];
    }
}
