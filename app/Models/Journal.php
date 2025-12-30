<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Journal extends Model
{
    use HasUlids,HasFactory;

    protected $fillable=[
        'name','abbreviation','issue_number','user_id'
    ];

    public  function teams()
    : HasMany
    {
        return $this->hasMany(Team::class);
    }

    public  function books()
    : HasMany
    {
        return $this->hasMany(JournalBook::class);
    }

    public  function issues()
    : HasMany
    {
        return $this->hasMany(JournalIssue::class);
    }

    public function owner()
    :BelongsTo
    {
        return $this->belongsTo(User::class,'user_id','id');
    }
}
