<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Althinect\FilamentSpatieRolesPermissions\Concerns\HasSuperAdmin;
use App\Traits\Eloquent;
use App\Traits\Scopes\FilterByAdmin;
use Filament\Facades\Filament;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Models\Contracts\HasName;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Jeffgreco13\FilamentBreezy\Traits\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class Admin extends Authenticatable implements MustVerifyEmail, HasAvatar, FilamentUser, HasName
{
    use HasSuperAdmin, HasUlids, FilterByAdmin, HasRoles, HasApiTokens, HasFactory, Notifiable, TwoFactorAuthenticatable, SoftDeletes;

    protected $table = 'admins';
    protected $guarded = 'admin';
    protected string $guard = 'admin';
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'identifier',
        'honorific_id',
        'user_name',
        'first_name',
        'last_name',
        'email',
        'password',
        'country_id',
        'avatar_url',
    ];
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'identifier',
        'honorific_id',
        'user_name',
        'first_name',
        'last_name',
        'email',
        'password',
        'country_id',
        'avatar_url',
        'full_name'
    ];

    protected $appends = ['full_name']; // Ensure 'full_name' is always available

    public function getFullNameAttribute(): string
    {
        $honorificName = Eloquent::get_honorific_abbreviation_from_id($this->honorific_id);
        return "{$honorificName} {$this->first_name} {$this->last_name}";
    }

    public function canAccessPanel(Panel $panel): bool
    {
        if ($panel->getId() === 'admin') {
            $filamentUser = Filament::auth()->user();
            return ($filamentUser->hasRole(['Super Admin', 'Administrator']));

        } elseif ($panel->getId() === 'central') {
            return (($this->email === 'amirhussain@outlook.com'));
        }
        return false;
    }

    public function getFilamentAvatarUrl(): ?string
    {
        return $this->avatar_url ? Storage::url($this->avatar_url) : null;
    }

    public function getFilamentName(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }



}
