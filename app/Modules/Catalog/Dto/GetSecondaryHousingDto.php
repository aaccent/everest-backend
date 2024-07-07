<?php

namespace App\Modules\Catalog\Dto;

class GetSecondaryHousingDto
{
    public function __construct(
        public array $pathParts
    )
    {
    }
}
