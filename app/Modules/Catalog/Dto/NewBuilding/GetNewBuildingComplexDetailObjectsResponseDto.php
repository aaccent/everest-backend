<?php

namespace App\Modules\Catalog\Dto\NewBuilding;

class GetNewBuildingComplexDetailObjectsResponseDto
{
    /**
     * @param GetNewBuildingComplexDetailObjectsDto[] $items
     * @param int $total
     * @param int $perPage
     * @param int $page
     */
    public function __construct(
        public array $items,
        public int   $total,
        public int   $perPage,
        public int   $page,
    )
    {
    }
}
