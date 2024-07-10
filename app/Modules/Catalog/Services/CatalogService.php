<?php

namespace App\Modules\Catalog\Services;

use App\Modules\Catalog\Contracts\CategoryRepositoryContract;
use App\Modules\Catalog\Contracts\CatalogServiceContract;
use App\Modules\Catalog\Contracts\ObjectRepositoryContract;
use App\Modules\Catalog\Dto\CategoryWithSubCategoryDto;
use App\Modules\Catalog\Dto\GetSecondaryHousingDto;
use App\Modules\Catalog\Dto\GetSubCategoriesDto;
use App\Modules\Catalog\Dto\ObjectDto;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class CatalogService implements CatalogServiceContract
{
    public function __construct(
        public CategoryRepositoryContract $catalogRepository,
        public ObjectRepositoryContract   $objectRepository,
    )
    {
    }

    /**
     * @param GetSecondaryHousingDto $getSecondaryHousingDto
     * @return array<ObjectDto>
     */
    public function getSecondaryHousing(GetSecondaryHousingDto $getSecondaryHousingDto): array
    {
        $ids = $this->catalogRepository->getSecondaryHousingCatalog(
            pathParts: $getSecondaryHousingDto->pathParts
        );

        $objectCategory = $this->catalogRepository->getObjectCategories(
            ids: $ids
        );

        return $this->objectRepository->getByIds($objectCategory);
    }

    /**
     * @return Builder[]|Collection
     */
    public function getAllCategories(): Collection
    {
        return $this->catalogRepository->getAllWithCategories();
    }

    public function getNewBuildings(GetSubCategoriesDto $getSubCategoriesDto): array
    {
        return $this->catalogRepository->getNewBuildingCatalog(
            pathParts: $getSubCategoriesDto->pathParts
        );

    }

    /**
     * @param array<string> $pathParts
     * @return array<CategoryWithSubCategoryDto>
     */
    public function getCategoriesByPath(array $pathParts): array
    {
        return $this->catalogRepository->getCategories($pathParts);
    }

    public function getSubCategories(GetSubCategoriesDto $getSubCategoriesDto): array
    {
        return [];
    }
}
