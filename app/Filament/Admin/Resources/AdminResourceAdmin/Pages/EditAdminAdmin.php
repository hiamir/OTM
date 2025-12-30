<?php

namespace App\Filament\Admin\Resources\AdminResourceAdmin\Pages;

use App\Filament\Actions\AuthSubmit;
use App\Filament\Admin\Resources\AdminResourceAdmin;
use App\Filament\Sharing\Resources\AdminResource\Pages\EditAdmin;
use App\Models\Admin;
use App\Traits\Helper;
use Closure;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Forms\Components\Split;
use Filament\Forms\Get;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Resources\Resource;
use Filament\Support\Colors\Color;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Rawilk\FilamentPasswordInput\Password;

//use App\Filament\Actions\Forms\WizardAction;
//use App\Forms\components\Wizard\Step;
class EditAdminAdmin extends EditAdmin
{

}
