<?php

namespace App\Modules\Catalog\Dto\NewBuilding;

class GroupedObjectDto
{
    public function __construct(
        public array $objects
    )
    {
    }
}
