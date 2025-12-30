<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManuscriptProgressTypeCategoryGroup extends Model
{
    use HasFactory;

    protected $table='manuscript_progress_type_category_groups';

    protected $fillable=[
        'name','slug','order'
    ];
}
