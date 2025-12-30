<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Team extends Model
{
    use  HasUlids, HasFactory;

    protected $fillable = [
        'name',
        'journal_id',
        'order'
    ];

    public function journal(){
        return $this->belongsTo(Journal::class);
    }

    public function team_has_roles():BelongsToMany
    {
        return $this->belongsToMany(Role::class,'team_has_roles')->withTimestamps();
    }


    public function team_has_users():BelongsToMany
    {
        return $this->belongsToMany(User::class,'team_has_users')->withTimestamps();
    }

    protected function roles()
    : Attribute
    {
        return Attribute::make(
            get: fn($value) =>  json_decode($value, true),

            set: fn($value) => json_encode($value)
        );
    }
}
