<?php

namespace App\Modules\Catalog\Dto;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Tool\Dto\FilterCustomFieldDto;

class GetSecondaryHousingDto
{
    /**
     * @param ObjectTypeEnum $objectType
     * @param array $pathParts
     * @param FilterCustomFieldDto[]|null $filters
     */
    public function __construct(
        public ObjectTypeEnum $objectType,
        public array          $pathParts,
        public ?array         $filters
    )
    {
    }
}
