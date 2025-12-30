<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WebsitePageHasSection extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable=['name','order','website_id','website_has_page_id','is_visible'];

//  WEBSITES
    public function websitePage(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(WebsiteHasPage::class);
    }

//  CONTENTS
    public function contents(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(WebsitePageSectionHasContentBlock::class)->orderBy('position');
    }
}
