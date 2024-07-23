<?php

namespace App\Modules\Catalog\Dto\Type;

class TypeWithCategoriesDto
{
    public function __construct(
        public int    $id,
        public string $name,
        public string $seo_url,
        public ?string $icon_url,
        public array  $categories,
    )
    {
    }
}
