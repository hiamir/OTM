<?php

namespace App\Models;

use Filament\Facades\Filament;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;

class Tenant extends BaseTenant implements TenantWithDatabase, FilamentUser
{
	use HasDatabase, HasDomains;



    public function canAccessPanel(Panel $panel): bool
    {
       if ($panel->getId() === 'central') {
            return (($this->email==='amirhussain@outlook.com'));
        }
        return false;
    }


}
