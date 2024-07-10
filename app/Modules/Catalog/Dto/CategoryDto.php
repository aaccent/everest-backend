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
     * @param string $seoUrl
     * @param string|null $iconUrl
     * @param ObjectTypeEnum $typeId
     */
    public function __construct(
        public int            $id,
        public string         $name,
        public string|null    $seoTitle,
        public string|null    $seoDescription,
        public string         $seoUrl,
        public ?string        $iconUrl,
        public ObjectTypeEnum $typeId,
    )
    {
    }
}
