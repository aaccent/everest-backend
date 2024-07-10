<?php

namespace App\Modules\Catalog\Dto;

class TypeDto
{
    public function __construct(
        public string  $id,
        public string  $name,
        public string  $seoTitle,
        public ?string $seoDescription,
        public ?string $seoKeywords,
        public ?string $iconPath,
        public array $categories
    )
    {
    }
}
