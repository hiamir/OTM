<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentExtension extends Model
{
    use HasFactory;

    protected $fillable=['name','format','extension'];
}
