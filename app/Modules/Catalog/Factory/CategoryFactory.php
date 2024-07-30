<?php

namespace App\Modules\Catalog\Factory;

use App\Modules\Catalog\Contracts\CatalogServiceContract;
use App\Modules\Catalog\Dto\CatalogDto;
use App\Modules\Catalog\Enums\ObjectDealTypeEnum;
use Illuminate\Contracts\Container\BindingResolutionException;

class CategoryFactory
{
    /**
     * @param ObjectDealTypeEnum|null $type
     * @return CatalogDto[]
     * @throws BindingResolutionException
     */
    public static function getCatalogMethod(?ObjectDealTypeEnum $type): array
    {
        return match ($type) {
            ObjectDealTypeEnum::RENT, ObjectDealTypeEnum::SALE => app()->make(CatalogServiceContract::class)->getCategoriesByObjectDealType($type),
            ObjectDealTypeEnum::RENT_ONE_DAY => app()->make(CatalogServiceContract::class)->getCategoryCatalogRentOneDay(),
            null => app()->make(CatalogServiceContract::class)->getAllCategories()
        };
    }
}
