<?php

namespace App\Modules\Catalog\Dto\NewBuilding;

use Carbon\Carbon;

class NewBuildingBuildingProgressDto
{
    public function __construct(
        public string $imagePath,
        public Carbon $date,
    )
    {
    }
}
