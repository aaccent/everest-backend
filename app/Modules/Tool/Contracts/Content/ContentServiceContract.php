<?php

namespace App\Modules\Tool\Contracts\Content;

use App\Modules\Catalog\Dto\NewBuildingDto;

interface ContentServiceContract
{
    /**
     * @return array<NewBuildingDto>
     */
    public function getNewBuildings(): array;
}
