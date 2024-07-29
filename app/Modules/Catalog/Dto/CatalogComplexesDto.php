<?php

namespace App\Modules\Catalog\Dto;

class CatalogComplexesDto
{
    public function __construct(
        public array $breadcrumbs,
        public array $categories = [],
        public array $objects = [],
    )
    {
    }
}
