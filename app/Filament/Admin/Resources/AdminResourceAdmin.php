<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\AdminResourceAdmin\Pages;
use App\Filament\Admin\Resources\AdminResourceAdmin\RelationManagers;
use App\Filament\Admin\Resources\UserResourceAdmin\Pages\CreateUserAdmin;
use App\Filament\Admin\Resources\UserResourceAdmin\Pages\ListUsersAdmin;
use App\Filament\Sharing\Resources\AdminResource;
use App\Mail\PasswordMail;
use App\Models\Admin;
use App\Models\Honorific;
use App\Models\Role;
use App\Tables\Columns\TagRolesColumn;
use App\Traits\Eloquent;
use App\Traits\Helper;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\Colors\Color;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\HtmlString;

class AdminResourceAdmin extends AdminResource
{

}
