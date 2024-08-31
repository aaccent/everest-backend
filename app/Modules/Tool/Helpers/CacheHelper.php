<?php

namespace App\Modules\Tool\Helpers;

class CacheHelper
{
    public static function getCacheKey($key, $category): string
    {
        return "get_count_filter_" . $key . "_" . $category;
    }
}
