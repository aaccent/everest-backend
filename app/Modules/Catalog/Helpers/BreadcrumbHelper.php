<?php

namespace App\Modules\Catalog\Helpers;

use App\Modules\Catalog\Contracts\CategoryRepositoryContract;
use App\Modules\Catalog\Contracts\Type\TypeRepositoryContract;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\System\Helpers\Makeable;

class BreadcrumbHelper
{
    use Makeable;

    public function getBreadcrumbs(ObjectTypeEnum  $typeEnum, array $path)
    {
        $typeRepository = app(TypeRepositoryContract::class);
        $categoryRepository = app(CategoryRepositoryContract::class);

        $typeTitle = $typeRepository->getByEnumType($typeEnum);

        $array = [];

        if ($path[0] === '') {
            return [$typeTitle->seoTitle];
        }

        foreach ($path as $item) {
            $array[] = $categoryRepository->getByTypeAndId($typeEnum, $item)->seoTitle;
        }

        return [$typeTitle->seoTitle, ...$array];
    }
}
