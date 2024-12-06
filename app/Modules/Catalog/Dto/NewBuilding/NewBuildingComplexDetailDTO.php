<?php

namespace App\Modules\Catalog\Dto\NewBuilding;

class NewBuildingComplexDetailDTO
{
    /**
     * @param array $breadcrumbs
     * @param NewBuildingDetailDto $complex
     * @param array $characteristics
     * @param array $gallery
     * @param int $objectCount
     * @param array $houseNumbers
     */
    public function __construct(
        public array                $breadcrumbs,
        public NewBuildingDetailDto $complex,
        public array                $characteristics,
        public array                $gallery,
        public int                  $objectCount,
        public array                $houseNumbers,
    )
    {
    }
}
