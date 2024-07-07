<?php

namespace App\Modules\Catalog\Contracts;

interface CatalogRepositoryContract
{
    public function getSecondaryHousingCatalog(array $pathParts);

    public function getObjectCategories(array $ids): array;
}
