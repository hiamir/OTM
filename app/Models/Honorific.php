<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Honorific extends Model
{
    use HasFactory;

    protected $fillable=['honorific_type_id','name','abbreviation','description'];

    public function honorific_type(){
        return $this->belongsTo(HonorificType::class);
    }

    public function honorificType()
    {
        return $this->belongsTo(HonorificType::class, 'honorific_type_id');
    }
}
