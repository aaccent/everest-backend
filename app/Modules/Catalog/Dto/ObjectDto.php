<?php

namespace App\Modules\Catalog\Dto;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use Carbon\Carbon;

class ObjectDto
{
    public function __construct(
        public int            $id,
        public string         $name,
        public string         $seoUrl,
        public int|null       $minArea,
        public ObjectTypeEnum $typeObject,
        public string         $description,
        public int            $price,
        public int            $priceDiscount,
        public int|null       $userId,
        public string|null    $mainImagePath,
        public ?string        $publicationTime
    )
    {
    }
}
