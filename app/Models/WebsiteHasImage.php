<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class WebsiteHasImage extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable=['name','identifier','description','is_company_logo'];

    public function websites(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Website::class, 'website_id');
    }
}
