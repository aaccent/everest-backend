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
        public ?float         $minArea,
        public ObjectTypeEnum $typeObject,
        public string         $category,
        public string         $description,
        public float          $price,
        public float          $priceDiscount,
        public ?string        $h1,
        public ?int           $userId,
        public ?string        $mainImagePath,
        public ?string        $publicationTime,
        public ?int           $typeOfLayoutId = null,
        public ?array         $tags = null,
        public ?float         $latitude = null,
        public ?float         $longitude = null,
        public ?string        $complexName = null,
        public ?string        $address = null,
    )
    {
    }
}
