<?php

namespace App\Models;

use App\Traits\Scopes\FilterByPermission;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission as SpatiePermission;

class Permission extends SpatiePermission
{
//    use FilterByPermission ;
    use HasUlids, HasFactory;

        protected $keyType = 'string';
        protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'model_name',
        'guard_name',
        'name',
    ];


}
