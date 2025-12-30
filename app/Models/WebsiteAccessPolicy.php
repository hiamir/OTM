<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsiteAccessPolicy extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description'];

    public function websites(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Website::class, 'access_policy_id');
    }

    public function policy_type(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(WebsiteAccessPolicyHasDifferentType::class, 'website_access_policy_id');
    }
}
