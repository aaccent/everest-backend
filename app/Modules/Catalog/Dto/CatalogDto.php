<?php

namespace App\Modules\Catalog\Dto;

class CatalogDto
{
    /**
     * @param string $breadcrumbs
     * @param array<ObjectDto> $objectList
     */
    public function __construct(
        public string $breadcrumbs,
        public array  $objectList,
    )
    {
    }
}
