<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BoardSubGroupMember extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['user_id', 'board_id','board_sub_group_id', 'board_group_id', 'sort', 'start_date', 'end_date'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function board_sub_group()
    {
        return $this->belongsTo(BoardSubGroup::class);
    }

    public function board_group()
    {
        return $this->belongsTo(BoardGroup::class)->withDefault();
    }
}
