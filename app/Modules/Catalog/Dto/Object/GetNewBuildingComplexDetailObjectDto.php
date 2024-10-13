<?php

namespace App\Modules\Catalog\Dto\Object;

class GetNewBuildingComplexDetailObjectDto
{
    public function __construct(
        public string $newBuildingSeoUrl,
        public int    $houseNumber,
        public int    $perPage,
        public int    $page,
        public ?array $filters = null
    )
    {
    }
}
