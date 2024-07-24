<?php

namespace App\Modules\Catalog\Dto\Type;

class TypeDto
{
    public function __construct(
        public string  $id,
        public ?string $iconPath,
        public string  $name,
        public ?string $seoTitle,
        public ?string $seoDescription,
        public ?string $seoKeywords,
        public ?string $seoUrl,
        public array   $categories,
    )
    {
    }
}
