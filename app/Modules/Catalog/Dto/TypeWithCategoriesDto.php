<?php

namespace App\Modules\Catalog\Dto;

class TypeWithCategoriesDto
{
    public function __construct(
        public int    $id,
        public string $name,
        public string $seoUrl,
        public array  $subCategoryList,
    )
    {
    }
}
