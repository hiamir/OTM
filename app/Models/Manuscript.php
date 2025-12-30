<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Manuscript extends Model implements HasMedia
{
    use HasUlids, HasFactory, InteractsWithMedia, SoftDeletes;

    protected $fillable
        = [
            'journal_id',
            'submission_id',
            'manuscript_type_id',
            'reference_id',
            'edm_reference_id',
            'doi',
            'title',
            'sub_title',
            'authors',
            'abstract',
            'manuscript_file',
            'user_id'
        ];

//        protected $casts = [
//            'authors' => 'array',
//        ];

    public function submittedBy(): BelongsTo
    {
        return $this->belongsTo(User::class,'user_id','id');
    }

    public function users():BelongsToMany
    {
        return $this->belongsToMany(User::class, 'manuscript_has_users');
    }

    public function manuscript_type(): BelongsTo
    {
        return $this->belongsTo(ManuscriptType::class);
    }

    protected function authors()
    : Attribute
    {
        return Attribute::make(
            get: fn($value) =>  json_decode($value, true),

          set: fn($value) => json_encode($value)
        );
    }

    protected function author_names()
    : Attribute
    {

        return Attribute::make(
            get: function($value) {

            $authors=   json_decode($value, true);
            $names=[];
            foreach($authors as $key=>$author){
                array_push($names,($author['first_name'].' '.$author['last_name']));
//             array_push($names,$author['first_name'].' '.$author['last_name']);

            }
            return ($names);
        },
            set: fn($value) => json_encode($value,)
        );


    }

    protected function addresses()
    : Attribute
    {
        return Attribute::make(
            get: fn($value) => json_decode($value, true),
            set: fn($value) => json_encode($value),
        );
    }

    protected function abstract()
    : Attribute
    {
        return Attribute::make(
            get: fn($value) => json_decode($value, true),
            set: fn($value) => json_encode($value),
        );
    }
}
