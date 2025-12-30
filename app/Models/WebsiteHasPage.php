<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsiteHasPage extends Model
{
    use HasFactory;

    protected $fillable = [
        'website_id',
        'website_page_type_id',
        'name',
        'slug',
        'description',
        'meta_description',
        'meta_title',
        'og_tags',
        'published',
    ];

    protected $casts = [
        'og_tags' => 'array',
    ];

// Accessor to decode og_tags from JSON to array
    public function getOgTagsAttribute($value)
    {
        return json_decode($value, true);
    }

// Mutator to encode og_tags from array to JSON
    public function setOgTagsAttribute($value)
    {
        $this->attributes['og_tags'] = json_encode($value);
    }

//  WEBSITES
    public function website(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Website::class, 'website_id');
    }

//  WEBSITE PAGE TYPE
    public function pageType(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(WebsitePageType::class, 'id');
    }

//  WEBSITE PAGE SECTIONS
    public function sections(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(WebsitePageHasSection::class);
    }

}
