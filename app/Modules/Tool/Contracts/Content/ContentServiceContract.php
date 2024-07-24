<?php

namespace App\Modules\Tool\Contracts\Content;

use App\Modules\Catalog\Dto\ObjectDto;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDto;


interface ContentServiceContract
{
    /**
     * @return array<NewBuildingDto>
     */
    public function getNewBuildings(): array;

    /**
     * @return array<ObjectDto>
     */
    public function getNewObjects(): array;
}
