<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManuscriptProgressTypeCategory extends Model
{
    use HasFactory;

    protected $fillable=['name','manuscript_progress_type_category_group_id','slug','description','icon','roles'];

    public function manuscript_progress(){
        return $this->hasMany(ManuscriptProgressType::class);
    }

    public function manuscript_progress_tracker(){
        return $this->hasMany(ManuscriptProgressTracker::class);
    }

    public function assigned_roles(){
        return $this->belongsTo(Role::class,'roles','id');
    }

    public function final_decision(){
        return $this->hasMany(ManuscriptProgressTypeCategoryHasFinalDecision::class);
    }

    public function manuscript_progress_type_category_group(){
        return $this->belongsTo(ManuscriptProgressTypeCategoryGroup::class);
}


    protected function roles()
    : Attribute
    {
        return Attribute::make(
            get: fn($value) => json_decode($value, true),
            set: fn($value) => json_encode($value),
        );
    }
}
