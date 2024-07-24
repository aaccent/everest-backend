<?php

namespace App\Modules\Catalog\Dto\NewBuilding;

class GetNewBuildingsDto
{
    public function __construct(
        public array $pathParts
    )
    {
    }
}
