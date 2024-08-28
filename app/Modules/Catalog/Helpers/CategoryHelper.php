<?php

namespace App\Modules\Catalog\Helpers;


use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\NewBuilding\NewBuilding;
use App\Modules\Catalog\Models\NewBuilding\NewBuildingList;
use App\Modules\Catalog\Models\Object\ObjectCategory;

class CategoryHelper
{
   public static function getCategoryByObjectId(int $objectId): ?string
   {
        $object = ObjectCategory::where('object_id', $objectId)->first();

        if (is_null($object)) {
            return self::getCategoryByNewBuilding($objectId);
        }
        $categoryId = $object->category_id;
        return Category::where('id', $categoryId)->first()->seo_url;
   }

   public static function getCategoryByNewBuilding(int $newBuildingId): ?string
   {
        $object = NewBuildingList::where('object_id', $newBuildingId)->first();
        if(is_null($object)) {
            return self::getCategoryByObjectId($newBuildingId);
        }
        $newBuilding = NewBuilding::where('id', $object->new_building_id)->first();
        return Category::where('id', $newBuilding->category_id)->first()->seo_url;
   }
}
