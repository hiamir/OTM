<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ManuscriptAbstractSubHeading extends Model
{
    use HasFactory;

    protected $fillable=[
        'manuscript_type_id','manuscript_abstract_sub_heading_id'
    ];

    public function manuscriptType()
    : BelongsTo
    {
        return $this->belongsTo(ManuscriptType::class);
    }

    public function sub_heading_type()
    : BelongsTo
    {
        return $this->belongsTo(ManuscriptAbstractSubHeadingType::class,'manuscript_abstract_sub_heading_id','id');
    }
}
