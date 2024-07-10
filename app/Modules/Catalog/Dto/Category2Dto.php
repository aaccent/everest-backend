<?php

namespace App\Modules\Catalog\Dto;

class Category2Dto
{
    public function __construct(
        public int     $id,
        public string  $name,
        public ?string $seo_title,
        public ?string $seo_keywords,
        public ?string $seo_description,
        public string  $seo_url,
        public ?string $icon_url,
        public ?int    $type_id,
    )
    {
    }
}
