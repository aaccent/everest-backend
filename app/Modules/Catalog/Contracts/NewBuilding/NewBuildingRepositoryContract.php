<?php

namespace App\Modules\Catalog\Contracts\NewBuilding;

use App\Modules\Catalog\Dto\NewBuildingDto;

interface NewBuildingRepositoryContract
{
    /**
     * @return array<NewBuildingDto>
     */
    public function getToMainPage(): array;
}
