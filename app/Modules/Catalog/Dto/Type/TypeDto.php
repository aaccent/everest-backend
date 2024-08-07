<?php

namespace App\Modules\Catalog\Dto\Type;

class TypeDto
{
    public function __construct(
        public int     $id,
        public ?string $iconPath,
        public string  $name,
        public ?string $title,
        public ?string $description,
        public ?string $seoKeywords,
        public ?string $seoUrl,
        public array   $categories,
    )
    {
    }
}
