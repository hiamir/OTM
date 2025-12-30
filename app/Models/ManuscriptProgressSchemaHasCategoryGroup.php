<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManuscriptProgressSchemaHasCategoryGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'manuscript_progress_schema_id',
        'manuscript_progress_type_category_group_id',
        'order'
    ];

    public function phase(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(ManuscriptProgressTypeCategoryGroup::class, 'manuscript_progress_type_category_group_id', 'id');
    }
}
