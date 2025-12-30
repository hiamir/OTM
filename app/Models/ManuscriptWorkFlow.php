<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ManuscriptWorkFlow extends Model
{
    use HasUlids,HasFactory;

    protected $fillable = [
        'manuscript_id',
        'manuscript_schema_id',
        'status_id',
        'hours',
        'planned_start_date',
        'planned_end_date',
        'actual_start_date',
        'actual_end_date',
        'notes',
        'isCompleted',
        'created_by',
        'updated_by',
    ];

    public function manuscript_progress_schema(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ManuscriptProgressSchema::class,'manuscript_schema_id','id');
    }

    public function tasks(){
        return $this->hasMany(ManuscriptWorkFlowTask::class,'workflow_id','id');
    }

    public function manuscript(): BelongsTo
    {
        return $this->belongsTo(Manuscript::class,'manuscript_id','id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(TaskStatus::class,'status_id','id');
    }
}
