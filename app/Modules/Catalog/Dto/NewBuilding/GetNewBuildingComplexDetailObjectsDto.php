<?php

namespace App\Modules\Catalog\Dto\NewBuilding;

use App\Modules\Catalog\Dto\Object\ObjectGalleryDto;

class GetNewBuildingComplexDetailObjectsDto
{
    public function __construct(
        public int     $id,
//        public ?int    $square,
//        public ?int    $room,
//        public ?int    $floor,
//        public ?int    $floors,
//        public ?string $finishType,
        public ?float  $price,
//        public ?int    $section,
//        public ?int    $flatNumber,
        public ?string $address,
//        public ?string $layoutUrl,

        public ?string $name,
        public ?string $complexName,
        public ?string $seoUrl,
        public ?string $minArea,
        public ?string $typeObject,
        public ?string $description,
        public ?float $priceDiscount,
        public ?int $userId,
        public ?string $publicationTime,
        public ?array $tags,
        public ?float $latitude,
        public ?float $longitude,



    )
    {
    }
}
