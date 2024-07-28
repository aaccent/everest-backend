<?php

namespace App\Modules\Catalog\Dto\NewBuilding;

class NewBuildingComplexDetailDTO
{
    /**
     * @param array $breadcrumbs
     * @param NewBuildingDto $complex
     * @param array $objects
     */
    public function __construct(
        public array $breadcrumbs,
        public NewBuildingDto $complex,
        public array $objects,
    )
    {
    }
}
