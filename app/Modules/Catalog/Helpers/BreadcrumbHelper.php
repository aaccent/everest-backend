<?php

namespace App\Modules\Catalog\Helpers;

use App\Modules\Catalog\Contracts\CategoryRepositoryContract;
use App\Modules\Catalog\Contracts\NewBuilding\ComplexRepositoryContract;
use App\Modules\Catalog\Contracts\ObjectRepositoryContract;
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
    public function getBreadcrumbs(ObjectTypeEnum $typeEnum, array $path, ?string $complexSeo = null): array
    {
        // TODO рефакториг мб, что-то придумать с app(...)
        $typeRepository = app(TypeRepositoryContract::class);
        $categoryRepository = app(CategoryRepositoryContract::class);
        $complexRepository = app(ComplexRepositoryContract::class);

        $typeTitle = $typeRepository->getByEnumType($typeEnum);

        $array = [];

        $type = new BreadcrumbDto(
            name: $typeTitle->title,
            seo: $typeTitle->seoUrl
        );

        if ($path[0] === '') {

            if (!is_null($complexSeo)) {
                $complex = $complexRepository->getByCode($complexSeo);

                $complex = new BreadcrumbDto(
                    name: $complex->name,
                    seo: $complex->code
                );

                return [$type, $complex];
            }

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

    /**
     * @param ObjectTypeEnum $typeEnum
     * @param array<string> $path
     * @param ?string $lastBreadcrumbName
     * @param ?string $lastBreadcrumbCode
     * @return array<array-key, BreadcrumbDto>
     */
    public function getBreadcrumbsComplex(
        ObjectTypeEnum $typeEnum,
        array          $path,
        ?string        $lastBreadcrumbName = null,
        ?string        $lastBreadcrumbCode = null
    ): array
    {
        $typeRepository = app(TypeRepositoryContract::class);
        $categoryRepository = app(CategoryRepositoryContract::class);

        $typeTitle = $typeRepository->getByEnumType($typeEnum);

        $breadcrumbs = [
            new BreadcrumbDto(
                name: $typeTitle->title ?? '',
                seo: $typeTitle->seoUrl ?? ''
            )
        ];

        $parentCategory = $categoryRepository->getByTypeAndCode($typeEnum, 'complexes');

        if ($parentCategory) {
            $breadcrumbs[] = new BreadcrumbDto(
                name: $parentCategory->name ?? '',
                seo: $parentCategory->seo_url ?? ''
            );
        }

        foreach ($path as $item) {
            $category = $categoryRepository->getByTypeAndCode($typeEnum, $item);

            if ($category && $category->name !== '') {
                $breadcrumbs[] = new BreadcrumbDto(
                    name: $category->name ?? '',
                    seo: $category->seo_url ?? ''
                );
            }
        }

        if ($lastBreadcrumbName) {
            $breadcrumbs[] = new BreadcrumbDto(
                name: $lastBreadcrumbName,
                seo: $lastBreadcrumbCode ?? ''
            );
        }

        return $breadcrumbs;
    }

    public function getBreadcrumbsWithObject(ObjectTypeEnum $typeEnum, array $path, ?string $seoObjectCode = null): array
    {
        $typeRepository = app(TypeRepositoryContract::class);
        $categoryRepository = app(CategoryRepositoryContract::class);
        $objectRepository = app(ObjectRepositoryContract::class);

        $typeTitle = $typeRepository->getByEnumType($typeEnum);

        $array = [];

        $type = new BreadcrumbDto(
            name: $typeTitle->title,
            seo: $typeTitle->seoUrl
        );
        if (!is_null($seoObjectCode)) {
            $objectDto = $objectRepository->getByCode($seoObjectCode);

            $object = new BreadcrumbDto(
                name: $objectDto->name,
                seo: $objectDto->seoUrl,
            );
        }

        if ($path[0] === '') {
            if (is_null($seoObjectCode)) {
                return [$type];
            }

            return [$type, $object];
        }

        foreach ($path as $item) {
            $category = $categoryRepository->getByTypeAndId($typeEnum, $item);

            $array[] = new BreadcrumbDto(
                name: $category->seoTitle,
                seo: $category->code
            );
        }

        if (is_null($seoObjectCode)) {
            return [$type, ...$array];
        }

        return [$type, ...$array, $object];
    }


}
