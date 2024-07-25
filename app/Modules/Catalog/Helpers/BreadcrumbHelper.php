<?php

namespace App\Modules\Catalog\Helpers;

use App\Modules\Catalog\Contracts\CategoryRepositoryContract;
use App\Modules\Catalog\Contracts\Type\TypeRepositoryContract;
use App\Modules\Catalog\Dto\BreadcrumbDto;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\System\Helpers\Makeable;

class BreadcrumbHelper
{
    use Makeable;

    /**
     * @param ObjectTypeEnum $typeEnum
     * @param array<string> $path
     * @return array[]|BreadcrumbDto[]
     */
    public function getBreadcrumbs(ObjectTypeEnum $typeEnum, array $path): array
    {
        $typeRepository = app(TypeRepositoryContract::class);
        $categoryRepository = app(CategoryRepositoryContract::class);

        $typeTitle = $typeRepository->getByEnumType($typeEnum);

        $array = [];

        $type = new BreadcrumbDto(
            name: $typeTitle->seoTitle,
            seo: $typeTitle->seoUrl
        );

        if ($path[0] === '') {
            return [$type];
        }

        foreach ($path as $item) {
            $category = $categoryRepository->getByTypeAndId($typeEnum, $item);

            $array[] = new BreadcrumbDto(
                name: $category->seoTitle,
                seo: $category->code
            );
        }

        return [$type, ...$array];
    }
}
