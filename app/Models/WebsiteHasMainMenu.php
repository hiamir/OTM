<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsiteHasMainMenu extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'menu_order',
        'type',
        'link',
       'show_in_right_panel',
        'is_active'
    ];

    public function websites(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Website::class, 'website_id');
    }

    public function submenus(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(WebsiteMainMenuHasSubMenu::class, 'main_menu_id');
    }

//    public function subMenus(): \Illuminate\Database\Eloquent\Relations\HasMany
//    {
//        return $this->hasMany(WebsiteMainMenuHasSubMenuPolicy::class)->orderBy('submenu_order');
//    }
}
