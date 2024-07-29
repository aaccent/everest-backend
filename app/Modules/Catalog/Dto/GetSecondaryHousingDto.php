<?php

namespace App\Modules\Catalog\Dto;

use App\Modules\Catalog\Enums\ObjectTypeEnum;

class GetSecondaryHousingDto
{
    public function __construct(
        public ObjectTypeEnum $objectType,
        public array          $pathParts
    )
    {
    }
}
