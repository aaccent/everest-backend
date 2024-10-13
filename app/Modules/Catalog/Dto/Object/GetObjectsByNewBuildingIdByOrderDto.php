<?php

namespace App\Modules\Catalog\Dto\Object;

class GetObjectsByNewBuildingIdByOrderDto
{
    public function __construct(
        public string $newBuildingSeo,
        public int    $houseNumber,
        public array  $objectIds,
        public int    $perPage,
        public int    $page,
        public ?string $sortWord = 'price',
        public string $orderBy = 'asc',
        public ?array $filters = null,
    )
    {
    }
}
