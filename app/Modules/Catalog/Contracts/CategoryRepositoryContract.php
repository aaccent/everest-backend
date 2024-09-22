<?php

namespace App\Modules\Catalog\Contracts;

use App\Modules\Catalog\Dto\CategoryDto;
use App\Modules\Catalog\Dto\CategoryWithSubCategoryDto;

use App\Modules\Catalog\Dto\NewBuilding\GroupedObjectDTO;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDetailDto;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDto;
use App\Modules\Catalog\Enums\ObjectDealTypeEnum;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Location\Dto\LocationObjectDto;
use App\Modules\Tool\Enum\Filter\SortFilterEnum;

interface CategoryRepositoryContract
{

    /**
     * @return array
     */
    public function getAllWithCategories(): array;

    /**
     * @param array $pathParts
     * @return mixed
     */
    public function getNewBuildingCatalog(array $pathParts): array;

    public function getSecondaryHousingCatalog(ObjectTypeEnum $objectType, array $pathParts);

    public function getObjectCategories(array $ids): array;

    public function getCategoriesNewBuildingsOrComplex(
        array $pathParts,
        SortFilterEnum $sortType,
        ?array $filter,
        ?LocationObjectDto $locationObjectDto = null
    ): array;

    /**
     * @param array<string> $pathParts
     * @return array<CategoryWithSubCategoryDto>
     */
    public function getCategories(array $pathParts): array;

    public function getByTypeAndId(ObjectTypeEnum $typeEnum, string $url): CategoryDto;

    public function getCategoriesByObjectDealType(ObjectDealTypeEnum $dealTypeEnum): array;

    public function getCountCategories(int $categoryId): int;

    public function getCategoriesByDealTypeShortTermRent(): array;

    public function getObjectCountByType(int $typeId): int;

    public function getNewBuildingDetailByCode(string $code): NewBuildingDetailDto;

    public function getNewBuildingByCode(array $pathParts): NewBuildingDto;

    public function getObjectsByNewBuildingId(int $newBuildingId): array;
}
