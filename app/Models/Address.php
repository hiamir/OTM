<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Address extends Model
{
    use HasFactory;

    protected $casts = [
        'config' => 'array',
    ];

    protected $fillable=[
        'organization_id','department_id'
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(DepartmentData::class);
    }

    public function organization():BelongsTo{
        return $this->belongsTo(Organization::class);
    }

    public function current_address(): BelongsToMany
    {
        return $this->belongsToMany(Address::class,'address_has_current_address','user_id', 'address_id','user_id','id');
    }


}
