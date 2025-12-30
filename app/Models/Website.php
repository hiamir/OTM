<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Website extends Model implements HasMedia
{
    use HasUlids, HasFactory,InteractsWithMedia,SoftDeletes;

    protected $fillable = ['organization_id', 'access_policy_id','website_type_id','menu'];

    /**
     * Get the organization that owns the website.
     */
    public function organization(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function department(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    // TYPES
    public function websiteTypes(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(WebsiteType::class,'website_type_id');
    }

    // IMAGES
    public function images(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(WebsiteHasImage::class, 'website_id');
    }

    // METRICS
    public function metrics(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(WebsiteHasMetric::class, 'website_id');
    }

    // MENU
    public function mainMenu(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(WebsiteHasMainMenu::class, 'website_id');
    }

    // PAGE
    public function pages(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(WebsiteHasPage::class, 'website_id');
    }



    // ACCESS POLICY
    public function accessPolicy(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(WebsiteAccessPolicy::class, 'access_policy_id');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('omj_logo_dark'); // Ensure collection name matches
    }

    //  WEBSITE PAGE SECTIONS
    public function pageSections(): \Illuminate\Database\Eloquent\Relations\HasManyThrough
    {
        return $this->hasManyThrough(WebsitePageHasSection::class, WebsiteHasPage::class);
    }

    //  WEBSITE PAGE SECTION HAS CONTENT
    public function content(): \Illuminate\Database\Eloquent\Relations\HasManyThrough
    {
        return $this->hasManyThrough(Website::class, WebsiteHasPage::class);
    }

    //  WEBSITE PAGE SECTION HAS CONTENT
    public function pageSectionContent()
//    : \Illuminate\Database\Eloquent\Relations\HasManyThrough
    {
        return $this->hasMany(WebsitePageSectionHasContentBlock::class);
//        return $this->hasManyThrough(WebsitePageSectionHasContentBlock::class, WebsitePageHasSection::class,'website_has_page_id','website_page_has_section_id','id','id');
    }



    //CONTENT TYPE
    public function contentType(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(WebsitePageContentType::class,'website_page_content_type_id','id');
    }
}

