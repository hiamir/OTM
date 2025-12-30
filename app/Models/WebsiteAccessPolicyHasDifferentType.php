<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsiteAccessPolicyHasDifferentType extends Model
{
    use HasFactory;

    protected $fillable = ['website_access_policy_id', 'name', 'description'];

    public function accessPolicy(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(WebsiteAccessPolicy::class, 'website_access_policy_id');
    }
}
