<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class State extends Model
{
    use HasFactory;

    protected $fillable=[
        'name',
        'country_id',
        'state_type_id',
        'state_code',
        'latitude',
        'longitude',
    ];

    public function country()
        : BelongsTo
    {
        return $this->belongsTo(Country::class);
    }


    public function state_type()
    : BelongsTo
    {
        return $this->belongsTo(StateType::class);
    }

    public function cities()
    : HasMany
    {
        return $this->hasMany(City::class);
    }
}
