<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsiteMainMenuHasSubMenu extends Model
{
    use HasFactory;
    protected $fillable = [
        'main_menu_id',
        'name',
        'description',
        'icon',
        'link',
        'submenu_order',
        'show_in_right_panel',
        'is_active'
    ];

    public function mainMenu(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(WebsiteHasMainMenu::class);
    }
}
