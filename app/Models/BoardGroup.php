<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;

class BoardGroup extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'board_id',
        'name',
        'roles',     // JSON array of role IDs or strings
        'sort',
    ];

    protected $casts = [
        'roles' => 'array', // Automatically handles JSON ↔ array conversion
    ];

    /**
     * The board this group belongs to
     */
    public function board(): BelongsTo
    {
        return $this->belongsTo(Board::class);
    }

    /**
     * Sub-groups under this group (e.g., "Medical Editors", "Technical Editors" under "Editorial Office")
     */
    public function subGroups(): HasMany
    {
        return $this->hasMany(BoardSubGroup::class, 'board_group_id')
            ->orderBy('sort');
    }

    /**
     * Helper: Get a specific role by index (useful in Blade if needed)
     */
    public function getRoleAtIndex(int $index): ?string
    {
        return $this->roles[$index] ?? null;
    }

    /**
     * Optional: Debug accessor – keep only during development
     * Remove or comment out in production to avoid log noise
     */
    // public function getRolesAttribute($value)
    // {
    //     $roles = is_array($value) ? $value : (is_string($value) ? json_decode($value, true) ?? [] : []);
    //
    //     Log::debug('BoardGroup roles accessed', [
    //         'board_group_id' => $this->id,
    //         'roles' => $roles,
    //         'raw_value' => $value
    //     ]);
    //
    //     return $roles;
    // }
}
