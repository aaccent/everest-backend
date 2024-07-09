<?php

namespace App\Modules\Catalog\Dto;

class GetSubCategoriesDto
{
    public function __construct(
        public array $pathParts
    )
    {
    }
}
