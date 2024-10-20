<?php

namespace App\Modules\Catalog\Dto\Object;

class GroupBylLayoutTypeDto
{
    public function __construct(
        public string  $name,
        public int     $typeOfLayoutId,
        public array   $params,
        public int     $count,
        public float   $priceFrom,
        public ?array   $filters,
        public ?string $address,
        public ?string $image
    )
    {
    }
}
