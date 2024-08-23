<?php

namespace App\Modules\Catalog\Helpers;


use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\Object\ObjectCategory;

class CategoryHelper
{
   public static function getCategoryByObjectId(int $objectId)
   {
        $object = ObjectCategory::where('object_id', $objectId)->first();

        if (is_null($object)) {
            return null;
        }
        $categoryId = $object->category_id;
        return Category::first('id', $categoryId)->first()->seo_url;
   }
}
