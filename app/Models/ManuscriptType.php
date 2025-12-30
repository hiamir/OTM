<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ManuscriptType extends Model
{
    use HasFactory;

    protected $fillable=[
        'name','heroicon','prefix','description'
    ];

    protected $table='manuscript_types';


    public function document_types():BelongsToMany
    {
        return $this->belongsToMany(DocumentType::class,'manuscript_type_has_document_types','manuscript_type_id','document_type_id');
    }

    public function abstract_sub_headings(): HasMany
    {
        return $this->hasMany(ManuscriptAbstractSubHeading::class);
    }
}
