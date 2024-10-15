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
        public array                $breadcrumbs,
        public NewBuildingDetailDto $complex,
        public array                $characteristics,
        public array                $gallery,
        public array                $objects,
        public array                $houseNumbers,
    )
    {
    }
}
