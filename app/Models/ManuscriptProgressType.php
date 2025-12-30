<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManuscriptProgressType extends Model
{
    use HasFactory;
    protected $fillable=[
        'name',
        'description',
        'manuscript_progress_type_category_id'
    ];

}
