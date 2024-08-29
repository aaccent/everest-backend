<?php

namespace App\Modules\Catalog\Dto\Object;

class SimmilarObjectDto
{
    public function __construct(
        public int     $id,
        public ?string  $h1,
        public ?string  $name,
        public string  $seoUrl,
        public ?string  $type,
        public ?string  $category,
        public string  $description,
        public string  $mainImagePath,
        public ?string  $address,
        public ?string  $text,
        public ?string $publicationTime,
        public float   $priceForMeter,
        public float   $price

    )
    {
    }
}
