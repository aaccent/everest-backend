<?php

namespace App\Modules\Catalog\Dto;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Tool\Dto\FilterCustomFieldDto;
use App\Modules\Tool\Enum\Filter\SortFilterEnum;

class GetObjectsToCatalogDto
{
    /**
     * @param ObjectTypeEnum $objectType
     * @param array $pathParts
     * @param FilterCustomFieldDto[]|null $filters
     * @param SortFilterEnum $sortType
     */
    public function __construct(
        public ObjectTypeEnum $objectType,
        public array          $pathParts,
        public ?array         $filters,
        public SortFilterEnum  $sortType,
    )
    {
    }
}
