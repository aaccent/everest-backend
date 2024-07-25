<?php

namespace App\Modules\Catalog\Dto;

class CatalogDto
{

    /**
     * @param array<string>|array[]|BreadcrumbDto[] $breadcrumbs
     * @param ObjectDto[]|array[] $objectList
     * @param array<CategoryWithSubCategoryDto> $categories
     */
    public function __construct(
        public array $breadcrumbs,
        public array $objectList,
        public array $categories = [],
    )
    {
    }
}
