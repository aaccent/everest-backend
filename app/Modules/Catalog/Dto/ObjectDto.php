<?php

namespace App\Modules\Catalog\Dto;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use Carbon\Carbon;

class ObjectDto
{
    public function __construct(
        public int            $id,
        public string         $title,
        public string|null    $name,
        public string|null    $minArea,
        public ObjectTypeEnum $typeObject,
        public string         $description,
        public string         $price,
        public string         $priceDiscount,
        public int|null       $userId,
        public string|null    $mainImagePath,
        public ?string        $publicationTime
    )
    {
    }
}
