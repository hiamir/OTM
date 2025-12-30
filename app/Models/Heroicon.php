<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Heroicon extends Model
{
    use HasFactory;

    protected $fillable=[
        'name','icon_solid','icon_outline'
    ];
}
