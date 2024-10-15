<?php

namespace App\Modules\Catalog\Dto\Object;

use App\Modules\Catalog\Enums\ObjectSortEnum;

class GetObjectsByNewBuildingIdByOrderDto
{
    public function __construct(
        public string          $newBuildingSeo,
        public int             $houseNumber,
        public array           $objectIds,
        public int             $perPage,
        public int             $page,
        public ?ObjectSortEnum $sortWord = ObjectSortEnum::PRICE,
        public string          $orderBy = 'asc',
        public ?array          $filters = null,
    )
    {
    }
}
