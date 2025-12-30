<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Country extends Model
{
    use HasFactory;

    protected $fillable
        = [
            'name',
            'iso2',
            'iso3',
            'numeric_code',
            'phone_code',
            'capital',
            'currency',
            'currency_name',
            'currency_symbol',
            'tid',
            'native',
            'region',
            'subregion',
            'timezones',
            'translations',
            'latitude',
            'longitude',
            'emoji',
            'emojiU'
        ];

    public function cities()
    : HasMany
    {
        return $this->hasMany(City::class);
    }

    public function states()
    : HasMany
    {
        return $this->hasMany(State::class);
    }

    protected function timezones()
    : Attribute
    {
        return Attribute::make(
            get: fn($value) => json_decode($value, true),
            set: fn($value) => json_encode($value),
        );
    }

    protected function translations()
    : Attribute
    {
        return Attribute::make(
            get: fn($value) => json_decode($value, true),
            set: fn($value) => json_encode($value,JSON_FORCE_OBJECT),
        );
    }

    protected function emoji()
    : Attribute
    {
        return Attribute::make(
            get: fn($value) => json_decode($value, true),
            set: fn($value) => json_encode($value),
        );
    }
}
