<?php

namespace App\Modules\Catalog\Dto\Object;

class GroupBylLayoutTypeToMainDto
{
    public function __construct(
        public int    $id,
        public string $name,
        public float  $minArea,
        public float  $minPrice,
    )
    {
    }
}
