<?php

namespace App\Modules\Catalog\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface CatalogRepositoryContract
{

    public function getAllWithCategories(): Collection;

    public function getSecondaryHousingCatalog(array $pathParts);

    public function getObjectCategories(array $ids): array;
}
