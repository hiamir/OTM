<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WebsitePageSectionHasContentBlock extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'type',
        'list_type',
        'content',
        'position',
        'parent_id',
        'list_level',
        'website_id',
        'website_has_page_id',
        'website_page_has_section_id'
    ];

    protected $casts = [
        'content' => 'array',
        'ordered' => 'boolean',
    ];

    public function getContentAttribute($value)
    {
        // If the value is already an array, return it directly
        if (is_array($value)) {
            return $value;
        }

        // Decode the JSON string into an array
        return json_decode($value, true) ?? [];
    }

    public function setContentAttribute($value)
    {
        // If the value is already a JSON string, store it directly
        if (is_string($value) && json_decode($value) !== null) {
            $this->attributes['content'] = $value;
        } else {
            // Encode the array into a JSON string
            $this->attributes['content'] = json_encode($value, JSON_UNESCAPED_UNICODE);
        }
    }


    //    CONTENT TYPE
    public function contentType(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(WebsitePageContentType::class,'website_page_content_type_id','id');
    }

    // A block can have many children
    public function children()
    {
        return $this->hasMany(WebsitePageHasContentBlock::class, 'parent_id')
            ->orderBy('position');
    }

    // A block belongs to a parent
    public function parent()
    {
        return $this->belongsTo(WebsitePageHasContentBlock::class, 'parent_id');
    }
}
