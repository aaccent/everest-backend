<?php

namespace App\Modules\Catalog\Dto;

use App\Modules\Catalog\Dto\Type\TypeDto;

class CatalogComplexesDto
{
    /**
     * @param TypeDto $type
     * @param array $breadcrumbs
     * @param array $categories
     * @param array $objects
     * @param null $paginator
     */
    public function __construct(
        public TypeDto $type,
        public array $breadcrumbs,
        public array $categories = [],
        public array $objects = [],
        public $paginator = null
    )
    {
    }
}
