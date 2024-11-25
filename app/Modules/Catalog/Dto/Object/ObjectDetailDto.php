<?php

namespace App\Modules\Catalog\Dto\Object;

use Carbon\Carbon;

class ObjectDetailDto
{
    public function __construct(
        public int     $id,
        public ?string $h1,
        public ?string $name,
        public string  $description,
        public ?string $mainImagePath,
        public ?string $address,
        public ?string $houseNumber,
        public ?string $seoDescription,
        public ?string $publicationTime,
        public float   $priceForMeter,
        public float   $price

    )
    {
    }
}
