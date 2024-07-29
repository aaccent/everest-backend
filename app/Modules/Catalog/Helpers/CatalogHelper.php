<?php

namespace App\Modules\Catalog\Helpers;

use App\Modules\Catalog\Contracts\CategoryRepositoryContract;

class CatalogHelper
{
    public static function getCountCategories(int $categoryId): int
    {
        $categoryRepository = app(CategoryRepositoryContract::class);

        return $categoryRepository->getCountCategories($categoryId);
    }

    public static function getObjectCountByType(int $typeId): int
    {
        $categoryRepository = app(CategoryRepositoryContract::class);

        return $categoryRepository->getObjectCountByType($typeId);
    }
}
