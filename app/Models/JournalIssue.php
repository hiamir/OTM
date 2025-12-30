<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JournalIssue extends Model
{
    use HasFactory;

    protected $fillable=[
      'number','name','year','issue_month','journal_id'
    ];
}
