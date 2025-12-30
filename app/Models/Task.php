<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasUlids,HasFactory;

    protected $fillable=[
    	'title',
	    'description',
	    'planned_start_date',
	    'planned_end_date',
	    'actual_start_date',
	    'actual_end_date',
	    'content',
	    'status_id',
	    'hours',
	    'user_id',
	    'created_by',
	    'updated_by'
    ];
}
