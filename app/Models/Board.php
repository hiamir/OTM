<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Traits\HasRoles;

class Board extends Model
{
    use HasUlids, HasFactory, HasRoles, SoftDeletes;

    protected $guard_name = 'web';

    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'name',
        'description',
        'website_id',
        'organization_id',
        'department_id',
    ];

    /**
     * Board Groups (e.g., Editor-in-chief, Associate Editors, Editorial Office)
     */
    public function groups(): HasMany
    {
        return $this->hasMany(BoardGroup::class, 'board_id')->orderBy('sort');
    }

    /**
     * Direct members attached to the board (not through group/sub-group)
     * Plus members in groups/sub-groups will be accessible via other relations
     */
    public function members(): HasMany
    {
        return $this->hasMany(BoardMember::class, 'board_id')
            ->whereNull('deleted_at')
            ->orderBy('sort');
    }

    /**
     * All sub-groups under this board (through groups)
     */
    public function subGroups(): HasManyThrough
    {
        return $this->hasManyThrough(
            BoardSubGroup::class,
            BoardGroup::class,
            'board_id',         // Foreign key on board_groups table
            'board_group_id',   // Foreign key on board_sub_groups table
            'id',               // Local key on boards table
            'id'                // Local key on board_groups table
        );
    }

    /**
     * Website this board belongs to
     */
    public function website(): BelongsTo
    {
        return $this->belongsTo(Website::class, 'website_id');
    }

    /**
     * Optional: Department and Organization (if stored directly on board)
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    // Note: These two were incorrect or unused in your original
    // Remove or fix if needed. They don't match your actual schema.

    // public function board_member_group(): HasManyThrough  ← incorrect
    // public function board_sub_group_members(): HasMany    ← no such table

    // If you need members through groups/sub-groups, use the controller logic
    // with eager loading instead (as we did: with('groups.subGroups', 'members'))



    public function board_group(): HasMany
    {
        return $this->hasMany(BoardGroup::class, 'board_id');
    }



    public function board_members(): HasMany
    {
        return $this->hasMany(BoardMember::class, 'board_id');
    }

    public function board_sub_groups(): HasManyThrough
    {
        return $this->hasManyThrough(
            BoardSubGroup::class,
            BoardGroup::class,
            'board_id',
            'board_group_id',
            'id',
            'id'
        );
    }

    public function board_member_group(): HasManyThrough
    {
        return $this->hasManyThrough(BoardMember::class, BoardGroup::class);
    }

    public function board_sub_group_members(): HasMany
    {
        return $this->hasMany(BoardSubGroupMember::class);
    }
}
