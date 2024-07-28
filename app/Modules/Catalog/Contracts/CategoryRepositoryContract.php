<?php

namespace App\Modules\Catalog\Contracts;

use App\Modules\Catalog\Dto\CategoryDto;
use App\Modules\Catalog\Dto\CategoryWithSubCategoryDto;

use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDto;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use Illuminate\Database\Eloquent\Collection;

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

    public function getSecondaryHousingCatalog(array $pathParts);

    public function getObjectCategories(array $ids): array;

    public function newBuildingsObjects(array $ids): array;

    public function getNewBuildingObjectIds(int $newBuildingId): array;

    public function getCategoriesNewBuildings(array $pathParts): array;

    /**
     * @param array<string> $pathParts
     * @return array<CategoryWithSubCategoryDto>
     */
    public function getCategories(array $pathParts): array;

    public function getByTypeAndId(ObjectTypeEnum $typeEnum, string $url): CategoryDto;

    public function getCountCategories(int $categoryId): int;

    public function getCategoriesAllSale() : array;

    public function getCategoriesAllRent() : array;

    public function getCategoriesByDealTypeShortTermRent(): array;

    public function getNewBuildingByCode(array $pathParts): NewBuildingDto;

    public function getObjectsByNewBuildingId(int $newBuildingId): array;
}
