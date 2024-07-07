<?php

namespace App\Modules\Catalog\Services;

use App\Modules\Catalog\Contracts\CatalogRepositoryContract;
use App\Modules\Catalog\Contracts\CatalogServiceContract;
use App\Modules\Catalog\Contracts\ObjectRepositoryContract;
use App\Modules\Catalog\Dto\GetSecondaryHousingDto;
use App\Modules\Catalog\Dto\ObjectDto;
use Illuminate\Database\Eloquent\Collection;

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

    public function getAllCategories()
    {
        return $this->catalogRepository->getAllWithCategories();
    }
}
