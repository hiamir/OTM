<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invitation extends Model
{
    use HasFactory;
        protected $table = 'invitations';

        protected $fillable = [
                'email',
                'role_id',
                'code',
                'accepted'
        ];

        public function role():BelongsTo
        {
            return $this->belongsTo(Role::class,'role_id','id');
        }
}
