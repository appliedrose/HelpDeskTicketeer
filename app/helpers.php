<?php

use App\Support\Badge;
use App\Models\Status;
use App\Models\Category;

if (! function_exists('badge_color')) {
    function badge_color(?string $key): string
    {
        return Badge::classes($key);
    }
}

if (! function_exists('badge_hex')) {
    function badge_hex(?string $key): string
    {
        return Badge::hex($key);
    }
}


if (! function_exists('status_id')) {
    function status_id(string $name): ?int
    {
        return \Illuminate\Support\Facades\Cache::remember(
            "status_id:{$name}",
            now()->addHour(),
            fn () => Status::where('name', $name)->value('id')
        );
    }
}


if (! function_exists('category_id')) {
    function category_id(string $name): ?int
    {
        return Category::where('name', $name)->value('id');
    }
}

