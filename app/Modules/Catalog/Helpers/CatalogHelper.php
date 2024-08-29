<?php

namespace App\Modules\Catalog\Helpers;

use App\Modules\Catalog\Contracts\CategoryRepositoryContract;
use App\Modules\Catalog\Dto\CategoryDto;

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

    public static function getGalleryByObjectId(int $objectId): array
    {
        $categoryRepository = app(CategoryRepositoryContract::class);
        return $categoryRepository->getGalleryByObjectId($objectId);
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
