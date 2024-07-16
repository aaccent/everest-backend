<?php

namespace App\Modules\Catalog\Services;

use App\Modules\Catalog\Contracts\CategoryRepositoryContract;
use App\Modules\Catalog\Contracts\CatalogServiceContract;
use App\Modules\Catalog\Contracts\ObjectRepositoryContract;
use App\Modules\Catalog\Dto\CategoryWithSubCategoryDto;
use App\Modules\Catalog\Dto\GetSecondaryHousingDto;
use App\Modules\Catalog\Dto\GetNewBuildingsDto;
use App\Modules\Catalog\Dto\ObjectDto;

class CatalogService implements CatalogServiceContract
{
    public function __construct(
        public CategoryRepositoryContract $catalogRepository,
        public ObjectRepositoryContract   $objectRepository,
    )
    {
    }

    /**
     * @return array
     */
    public function getAllCategories(): array
    {
        return $this->catalogRepository->getAllWithCategories();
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
     * @param GetNewBuildingsDto $getSubCategoriesDto
     * @return array
     */
    public function getNewBuildings(GetNewBuildingsDto $getSubCategoriesDto): array
    {
        $ids = $this->catalogRepository->getNewBuildingCatalog(
            pathParts: $getSubCategoriesDto->pathParts
        );

        $objectCategory = $this->catalogRepository->getObjectCategories($ids);

        $newBuildingsObject = $this->catalogRepository->newBuildingsObjects($ids);

        $newBuildingObjectIds = [];

        foreach ($newBuildingsObject as $newBuildingId) {
            $newBuildingObjectIds = array_merge(
                $newBuildingObjectIds, $this->catalogRepository->getNewBuildingObjectIds($newBuildingId)
            );
        }

        $allObjectsNewBuildings = array_unique(array_merge($objectCategory, $newBuildingObjectIds));

        return $this->objectRepository->getByIds($allObjectsNewBuildings);
    }

    public function getNewBuildingsComplexes(GetNewBuildingsDto $getSubCategoriesDto): array
    {
        $idsComplexes = $this->catalogRepository->getNewBuildingCatalogComplexesCategory(
            pathParts: $getSubCategoriesDto->pathParts
        );

        $newBuildingObjectIds = [];

        foreach ($idsComplexes as $newBuildingId) {
            $newBuildingObjectIds = array_merge(
                $newBuildingObjectIds, $this->catalogRepository->getNewBuildingObjectIds($newBuildingId)
            );
        }

        $allObjectsNewBuildings = array_unique(array_merge($idsComplexes, $newBuildingObjectIds));

        return $this->objectRepository->getByIds($allObjectsNewBuildings);
    }

    public function getCategoriesByPathComplex(array $pathParts): array
    {
        return $this->catalogRepository->getCategoriesComplex($pathParts);
    }

    /**
     * @param array<string> $pathParts
     * @return array<CategoryWithSubCategoryDto>
     */
    public function getCategoriesByPathNewBuildings(array $pathParts): array
    {
        return $this->catalogRepository->getCategoriesNewBuildings($pathParts);
    }

    /**
     * @param array<string> $pathParts
     * @return array<CategoryWithSubCategoryDto>
     */
    public function getCategoriesByPath(array $pathParts): array
    {
        return $this->catalogRepository->getCategories($pathParts);
    }
}
