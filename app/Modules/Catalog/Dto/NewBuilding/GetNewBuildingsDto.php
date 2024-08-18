<?php

namespace App\Modules\Catalog\Dto\NewBuilding;

use App\Modules\Tool\Dto\FilterCustomFieldDto;

class GetNewBuildingsDto
{
    /**
     * @param array $pathParts
     * @param FilterCustomFieldDto[]|null $filters
     */
    public function __construct(
        public array  $pathParts,
        public ?array $filters
    )
    {
    }
}
