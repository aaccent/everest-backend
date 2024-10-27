<?php

namespace App\Modules\Catalog\Dto\NewBuilding;

class GetNewBuildingComplexDetailObjectsDto
{
    public function __construct(
        public int     $id,
        public ?int    $square,
        public ?int    $room,
        public ?int    $floor,
        public ?int    $floors,
        public ?string $finishType,
        public ?float  $price,
        public ?int    $section,
        public ?int    $flatNumber,
        public ?string $address,
        public ?string $layoutUrl,
        public ?string $seoUrl,

    )
    {
    }
}
