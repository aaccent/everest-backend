<?php

namespace App\Modules\Catalog\Dto;

class CatalogDto
{

    /**
     * @param string $breadcrumbs
     * @param array<ObjectDto> $objectList
     * @param array<CategoryWithSubCategoryDto> $categories
     */
    public function __construct(
        public string $breadcrumbs,
        public array  $objectList,
        public array  $categories = [],
    )
    {
    }
}
