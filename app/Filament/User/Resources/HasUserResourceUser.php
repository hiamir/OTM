<?php

namespace App\Filament\User\Resources;

use App\Filament\Sharing\Resources\UserResource;
use App\Filament\User\Resources\UserResourceUser\Pages;
use App\Filament\Sharing\Resources\UserResource\RelationManagers;
use App\Models\User;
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
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\HtmlString;

class HasUserResourceUser extends UserResource
{


}
