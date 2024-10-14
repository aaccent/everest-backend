<?php

namespace App\Modules\Catalog\Dto\Object;

use App\Modules\Catalog\Enums\ObjectSortEnum;

class GetNewBuildingComplexDetailObjectDto
{
    public function __construct(
        public string          $newBuildingSeoUrl,
        public int             $houseNumber,
        public int             $perPage,
        public int             $page,
        public ?ObjectSortEnum $objectSortEnum,
        public string          $orderBy,
        public ?array          $filters = null
    )
    {
    }
}
