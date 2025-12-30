<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Organization extends Model
{
    use HasUlids,HasFactory;

    protected $table = 'organizations';

    protected $fillable
        = [
            'name',
            'abbreviation',
            'organization_type_id',
            'country_id',
            'state_id',
            'city_id',
            'domains',
            'web_pages',
            'country',
        ];

    public static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->id = strtolower(Str::ulid()->toBase32());
        });
    }

    protected $casts = [
        'domains' => 'array',
        'web_pages' => 'array',
    ];

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class, 'state_id', 'id');
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class, 'city_id', 'id');
    }



//    public function colleges(): HasMany
//    {
//        return $this->HasMany(College::class, 'organization_id', 'id');
//    }

    public function organization_type(): BelongsTo
    {
        return $this->belongsTo(OrganizationType::class);
    }

    public function departments()
    : HasMany {
            return $this->hasMany(Department::class);
    }
    protected function domains(): Attribute
    {
        return Attribute::make(
            get: fn($value) => json_decode($value, true),
            set: fn($value) => json_encode($value),
        );
    }

    protected function webPages(): Attribute
    {
        return Attribute::make(
            get: fn($value) => json_decode($value, true),
            set: fn($value) => json_encode($value),
        );
    }
}

