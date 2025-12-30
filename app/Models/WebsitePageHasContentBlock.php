<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WebsitePageHasContentBlock extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = [
        'name',
        'type',
        'list_type',
        'content',
        'position',
        'parent_id',
        'list_level',
        'website_id',
//        'website_page_content_type_id',
        'website_has_page_id', // If you have a relationship with pages
    ];

//    public function setContentAttribute($value)
//    {
//        $type = WebsitePageContentType::find($this->website_page_content_type_id);
//
//        if ($type->slug === 'link') {
//            // Store link details as JSON
//            $this->attributes['content'] = json_encode([
//                'link' => $value, // Store link data under the 'link' key
//            ]);
//        } else {
//            // Store plain text under a dynamic key (e.g., 'title', 'heading1')
//            $this->attributes['content'] = json_encode([
//                $type->slug => $value['text'], // e.g., 'title' => 'Welcome to Our Website'
//            ]);
//        }
//    }

    /**
     * Transform content based on the type.
     */
//    public function getContentAttribute($value)
//    {
//
//        $type = WebsitePageContentType::find($this->website_page_content_type_id);
//
//        $content = json_decode($value, true);
//
//        if($type===null){
//
//            return $content['text'];
//        }
//
//        if ($type->slug === 'link') {
//            // Return link data
//            return $content['link'];
//        } else {
//            // Return plain text under the dynamic key
//            return ['text' => $content[$type->slug]];
//        }
//    }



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
