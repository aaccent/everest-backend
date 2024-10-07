<?php

namespace App\Modules\Catalog\Helpers;

use App\Modules\Catalog\Contracts\CategoryRepositoryContract;
use App\Modules\Catalog\Dto\CategoryDto;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\NewBuilding\NewBuilding;
use App\Modules\Catalog\Models\Object\ObjectCategory;
use Illuminate\Support\Facades\Storage;

class CatalogHelper
{
    public static function getCountCategories(int $categoryId): int
    {
        $categoryRepository = app(CategoryRepositoryContract::class);
        $count = $categoryRepository->getCountObjectByCategory($categoryId);
        return $count;
    }

    public static function getObjectCountByType(int $typeId): int
    {
        $categoryRepository = app(CategoryRepositoryContract::class);
        return $categoryRepository->getObjectCountByType($typeId);
    }
    public static function getCountObjectByCategory(int $categoryId): int
    {
        $category = Category::query()->find($categoryId);

        if ($category->seo_url === 'complexes') {
            return NewBuilding::query()->where('category_id', $categoryId)->count();
        }

        return ObjectCategory::query()
            ->where('category_id', $categoryId)
            ->count();
    }
    public static function getGalleryByObjectId(int $objectId, int $count): array
    {
        $categoryRepository = app(CategoryRepositoryContract::class);
        $images = $categoryRepository->getGalleryByObjectId($objectId, $count);

        if(is_null($images)) {
            return ["images" =>null, "count" => 0];
        }
        $count = $categoryRepository->getCountImagesWithoutFirsts($objectId, $count);

        return ["images" => $images, "count"=>$count];
    }

    /**
     * @param array<CategoryDto> $data
     * @return int
     */
    public static function getCountByArray(array $data): int
    {
        $count = 0;
        foreach ($data as $item) {
            $count = $count + $item->count;
        }
        return $count;
    }
}
