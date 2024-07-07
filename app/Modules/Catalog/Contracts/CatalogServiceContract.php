<?php

namespace App\Modules\Catalog\Contracts;

use App\Modules\Catalog\Dto\GetSecondaryHousingDto;
use App\Modules\Catalog\Dto\ObjectDto;

interface CatalogServiceContract
{

    public function getAllCategories();

    /**
     * @param GetSecondaryHousingDto $getSecondaryHousingDto
     * @return array<ObjectDto>
     */
    public function getSecondaryHousing(GetSecondaryHousingDto $getSecondaryHousingDto): array;
}
