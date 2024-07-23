<?php

namespace App\Modules\Tool\Contracts\Content;

use App\Modules\Catalog\Dto\NewBuildingDto;
use App\Modules\Catalog\Dto\ObjectDto;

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
