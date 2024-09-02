<?php

namespace App\Modules\Catalog\Dto;

use App\Modules\Catalog\Dto\Type\TypeDto;

class CatalogComplexesDto
{
    public function __construct(
        public TypeDto $type,
        public array $breadcrumbs,
        public array $categories = [],
        public array $objects = [],
    )
    {
    }
}
