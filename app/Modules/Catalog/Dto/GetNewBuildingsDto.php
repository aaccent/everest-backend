<?php

namespace App\Modules\Catalog\Dto;

class GetNewBuildingsDto
{
    public function __construct(
        public array $pathParts
    )
    {
    }
}
