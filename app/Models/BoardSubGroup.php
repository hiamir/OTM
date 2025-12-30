<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class BoardSubGroup extends Model
{
    use SoftDeletes;

    protected $fillable = ['board_id','board_group_id', 'name', 'sort','roles'];

    /**
     * Get the board that owns the sub-group.
     */
    public function board(): BelongsTo
    {
        return $this->belongsTo(Board::class);
    }

    protected $casts = [
        'roles' => 'array', // Cast roles as array for JSON handling
    ];
    /**
     * Get the board group that owns the sub-group.
     */
    public function board_group(): BelongsTo
    {
        return $this->belongsTo(BoardGroup::class);
    }

    /**
     * Get the members of the sub-group.
     */
    public function board_sub_group_members(): HasMany
    {
        return $this->hasMany(BoardSubGroupMember::class, 'board_sub_group_id');
    }

    // In your BoardSubGroup model
    protected static function boot()
    {
        parent::boot();

        static::updating(function ($model) {
            if ($model->isDirty('sort')) {
                DB::transaction(function () use ($model) {
                    $oldSort = $model->getOriginal('sort');
                    $newSort = $model->sort;
                    $groupId = $model->board_group_id;

                    if ($newSort > $oldSort) {
                        // Moving down in the list
                        BoardSubGroup::where('board_group_id', $groupId)
                            ->where('sort', '>', $oldSort)
                            ->where('sort', '<=', $newSort)
                            ->where('id', '!=', $model->id)
                            ->decrement('sort');
                    } else {
                        // Moving up in the list
                        BoardSubGroup::where('board_group_id', $groupId)
                            ->where('sort', '>=', $newSort)
                            ->where('sort', '<', $oldSort)
                            ->where('id', '!=', $model->id)
                            ->increment('sort');
                    }
                });
            }
        });
    }

//    protected static function boot()
//    {
//        parent::boot();
//
//        static::creating(function ($model) {
//            // Log to check if board_group_id is being overridden
//            \Illuminate\Support\Facades\Log::debug('BoardSubGroup creating', [
//                'board_group_id' => $model->board_group_id,
//                'attributes' => $model->getAttributes(),
//            ]);
//
//            // Prevent override of board_group_id
//            if (!\App\Models\BoardGroup::where('id', $model->board_group_id)->exists()) {
//                \Illuminate\Support\Facades\Log::error('Invalid board_group_id in BoardSubGroup creating', [
//                    'board_group_id' => $model->board_group_id,
//                ]);
//                throw new \Exception('Invalid board group ID provided.');
//            }
//        });
//
//        static::saving(function ($model) {
//            // Log to check if board_group_id is being overridden
//            \Illuminate\Support\Facades\Log::debug('BoardSubGroup saving', [
//                'board_group_id' => $model->board_group_id,
//                'attributes' => $model->getAttributes(),
//            ]);
//
//            // Prevent override of board_group_id
//            if (!\App\Models\BoardGroup::where('id', $model->board_group_id)->exists()) {
//                \Illuminate\Support\Facades\Log::error('Invalid board_group_id in BoardSubGroup saving', [
//                    'board_group_id' => $model->board_group_id,
//                ]);
//                throw new \Exception('Invalid board group ID provided.');
//            }
//        });
//    }
}
