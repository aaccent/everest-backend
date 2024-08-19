<?php

namespace App\Modules\Catalog\Dto\NewBuilding;

use App\Modules\Tool\Dto\FilterCustomFieldDto;
use App\Modules\Tool\Enum\Filter\SortFilterEnum;

class GetNewBuildingsDto
{
    /**
     * @param array $pathParts
     * @param SortFilterEnum $sortType
     * @param FilterCustomFieldDto[]|null $filters
     */
    public function __construct(
        public array  $pathParts,
        public SortFilterEnum $sortType,
        public ?array $filters
    )
    {
    }
}
