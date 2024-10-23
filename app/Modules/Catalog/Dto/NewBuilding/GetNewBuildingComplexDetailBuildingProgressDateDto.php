<?php

namespace App\Modules\Catalog\Dto\NewBuilding;

use Carbon\Carbon;

class GetNewBuildingComplexDetailBuildingProgressDateDto
{
    public function __construct(
        public Carbon $dateFrom,
        public Carbon $dateTo,
    )
    {
    }
}
