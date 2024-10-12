<?php

namespace App\Modules\Catalog\Dto\Object;

class GroupBylLayoutTypeDto
{
    public function __construct(
        public string $name,
        public int    $typeOfLayoutId,
        public array  $characteristics,
        public int    $objectCount,
    )
    {
    }
}
