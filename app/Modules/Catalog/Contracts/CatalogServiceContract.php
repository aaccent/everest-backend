<?php

namespace App\Modules\Catalog\Contracts;

use App\Modules\Catalog\Dto\Category2Dto;
use App\Modules\Catalog\Dto\CategoryWithSubCategoryDto;
use App\Modules\Catalog\Dto\GetSecondaryHousingDto;
use App\Modules\Catalog\Dto\NewBuilding\GetNewBuildingsDto;
use App\Modules\Catalog\Dto\ObjectDto;
use App\Modules\Catalog\Enums\ObjectDealTypeEnum;

interface CatalogServiceContract
{
    /**
     * @return array
     */
    public function getAllCategories(): array;

    /**
     * @param GetSecondaryHousingDto $getSecondaryHousingDto
     * @return array<ObjectDto>
     */
    public function getSecondaryHousing(GetSecondaryHousingDto $getSecondaryHousingDto): array;

    /**
     * @param GetNewBuildingsDto $getSubCategoriesDto
     * @return array
     */
    public function getNewBuildings(GetNewBuildingsDto $getSubCategoriesDto): array;

    /**
     * @param array $pathParts
     * @return array
     */
    public function getCategoriesByPathNewBuildings(array $pathParts): array;

    /**
     * @param array<string> $pathParts
     * @return array<CategoryWithSubCategoryDto>
     */
    public function getCategoriesByPath(array $pathParts): array;

    public function getCategoryCatalogRentOneDay(): array;

    public function getCategoriesByObjectDealType(ObjectDealTypeEnum $dealTypeEnum): array;
}
