<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DepartmentData extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';
    public $incrementing = true;

    protected $fillable = [
        'name',
        'prefix',
        'department_type_id',
        'organization_id',
    ];

    public function department_types(): BelongsTo
    {
        return $this->belongsTo(DepartmentType::class, 'department_type_id', 'id');
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id', 'id');
    }

    public function department_data_specialities(): HasMany
    {
        return $this->hasMany(DepartmentDataSpeciality::class);
    }
}
