<?php

namespace App\Modules\Catalog\Dto;

use App\Modules\Catalog\Enums\ObjectTypeEnum;

class CategoryDto
{

    /**
     * @param int $id
     * @param string $name
     * @param string|null $seoTitle
     * @param string|null $seoDescription
     * @param string $seo_url
     * @param string|null $icon_url
     * @param ObjectTypeEnum $typeId
     */
    public function __construct(
        public int            $id,
        public string         $name,
        public string|null    $seoTitle,
        public string|null    $seoDescription,
        public string         $seo_url,
        public ?string        $icon_url,
        public ObjectTypeEnum $typeId,
    )
    {
    }
}
