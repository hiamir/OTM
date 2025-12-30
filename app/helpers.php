<?php

use Illuminate\Support\Facades\Route;

if (! function_exists('safe_route')) {
    function safe_route(string $name, string $fallback = null)
    {
        if (Route::has($name)) {
            return route($name);
        }

        return $fallback
            ? url($fallback)
            : route('404');
    }
}
