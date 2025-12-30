<?php

namespace App\Models;

use App\Filament\User\Resources\ManuscriptProgressSchemaHasCategoryGroupResource;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ManuscriptProgressSchema extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'progress'];

    public function category_group(): BelongsToMany
    {
        return $this->belongsToMany(ManuscriptProgressTypeCategoryGroup::class,
            'manuscript_progress_schema_has_category_group',
//            'manuscript_progress_schema_id',
//            'manuscript_progress_type_category_group_id',
//            'id',
//            'id'
        )->withPivot('order')->withTimestamps();
    }

//    public function phases(): \Illuminate\Database\Eloquent\Relations\HasMany
//    {
//        return $this->hasMany(ManuscriptProgressSchemaHasCategoryGroupResource::class,'manuscript_progress_schema_id','id');
//    }

    protected function progress(): Attribute
    {
        return Attribute::make(
            get: fn($value) => json_decode($value, true),
            set: fn($value) => json_encode($value),
        );
    }
}
