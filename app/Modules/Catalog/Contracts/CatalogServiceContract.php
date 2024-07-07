<?php

namespace App\Modules\Catalog\Contracts;

use App\Modules\Catalog\Dto\GetSecondaryHousingDto;
use App\Modules\Catalog\Dto\ObjectDto;

interface CatalogServiceContract
{
    /**
     * @param GetSecondaryHousingDto $getSecondaryHousingDto
     * @return array<ObjectDto>
     */
    public function getSecondaryHousing(GetSecondaryHousingDto $getSecondaryHousingDto): array;
}
