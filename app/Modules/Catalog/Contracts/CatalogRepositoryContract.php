<?php

namespace App\Modules\Catalog\Contracts;

use App\Modules\Catalog\Dto\CategoryWithSubCategoryDto;

use Illuminate\Database\Eloquent\Collection;

interface CatalogRepositoryContract
{

    public function getAllWithCategories(): Collection;

    public function getNewBuildingCatalog(array $pathParts);

    public function getSecondaryHousingCatalog(array $pathParts);

    public function getObjectCategories(array $ids): array;

    /**
     * @param array<string> $pathParts
     * @return array<CategoryWithSubCategoryDto>
     */
    public function getCategories(array $pathParts): array;
}
