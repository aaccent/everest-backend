<?php

namespace App\Modules\Catalog\Dto;

use App\Modules\Catalog\Dto\Type\TypeDto;

class CatalogDto
{

    /**
     * @param array<string>|array[]|BreadcrumbDto[] $breadcrumbs
     * @param ObjectDto[]|array[] $objectList
     * @param CategoryWithSubCategoryDto[] $categories
     * @param TypeDto $type ,
     */
    public function __construct(
        public TypeDto $type,
        public array   $breadcrumbs,
        public array   $objectList,
        public int     $total,
        public int     $page,
        public int     $perPage,
        public array   $categories = [],
    )
    {
    }
}
