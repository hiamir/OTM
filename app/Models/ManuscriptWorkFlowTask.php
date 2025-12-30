<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ManuscriptWorkFlowTask extends Model
{
    use HasUlids,HasFactory;

    protected $table='manuscript_work_flow_has_tasks';

    protected $fillable = [
        'category_group_id',
        'workflow_id',
        'user_id',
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

    public function category_group(): BelongsTo
    {
        return $this->belongsTo(ManuscriptProgressTypeCategoryGroup::class,'category_group_id','id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(TaskStatus::class,'status_id','id');
    }
}
