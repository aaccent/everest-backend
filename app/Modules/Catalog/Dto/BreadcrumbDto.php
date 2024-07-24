<?php

namespace App\Modules\Catalog\Dto;

class BreadcrumbDto
{
    public function __construct(
        public string $name,
        public string $seo
    )
    {
    }
}
