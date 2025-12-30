<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DepartmentDataSpeciality extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'department_data_id',
    ];

    public function department_data_sub_specialities()
    {
        return $this->hasMany(DepartmentDataSubSpeciality::class);
    }
}
