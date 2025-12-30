<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Althinect\FilamentSpatieRolesPermissions\Concerns\HasSuperAdmin;
use App\Traits\Eloquent;
use App\Traits\Scopes\FilterByRole;
use App\Traits\Scopes\FilterByUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Models\Contracts\HasName;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Jeffgreco13\FilamentBreezy\Traits\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\PermissionRegistrar;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail, HasAvatar, HasName
{
    use HasSuperAdmin,FilterByUser, HasUlids, HasApiTokens, HasFactory, Notifiable, TwoFactorAuthenticatable, SoftDeletes, HasRoles;

    protected $table = 'users';

    protected $guarded = 'web';

    protected string $guard = 'web';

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
        'full_name'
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
        'id' => 'string',
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    protected function getTableQuery(): Builder
    {
        return parent::getTableQuery()->orderBy('first_name')->orderBy('last_name');
    }

    public function getFilamentName(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getFilamentAvatarUrl(): ?string
    {
        return $this->avatar_url ? tenant_asset($this->avatar_url) : null;
    }


    protected $appends = ['full_name']; // Ensure 'full_name' is always available

    public function getFullNameAttribute(): string
    {
        $honorificName = Eloquent::get_honorific_abbreviation_from_id($this->honorific_id);
        return "{$honorificName} {$this->first_name} {$this->last_name}";
    }

    public function organizations(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id', 'id');
    }


    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }

//    public function getFilamentAvatarUrl(): ?string
//    {
//        return $this->avatar_url ? Storage::url($this->avatar_url) : null;
//    }

    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'user_has_teams')->withTimestamps();
    }



}
