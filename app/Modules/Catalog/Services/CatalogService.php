<?php

namespace App\Modules\Catalog\Services;

use App\Modules\Catalog\Contracts\CatalogRepositoryContract;
use App\Modules\Catalog\Contracts\CatalogServiceContract;
use App\Modules\Catalog\Contracts\ObjectRepositoryContract;
use App\Modules\Catalog\Dto\CategoryWithSubCategoryDto;
use App\Modules\Catalog\Dto\GetSecondaryHousingDto;
use App\Modules\Catalog\Dto\ObjectDto;

class CatalogService implements CatalogServiceContract
{
    public function __construct(
        public CatalogRepositoryContract $catalogRepository,
        public ObjectRepositoryContract  $objectRepository,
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
     * @param array<string> $pathParts
     * @return array<CategoryWithSubCategoryDto>
     */
    public function getCategoriesByPath(array $pathParts): array
    {
        return $this->catalogRepository->getCategories($pathParts);
    }
}
