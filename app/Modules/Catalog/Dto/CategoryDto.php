<?php

namespace App\Modules\Catalog\Dto;

use App\Modules\Catalog\Enums\ObjectTypeEnum;

class CategoryDto
{

    /**
     * @param int $id
     * @param string|null $iconPath
     * @param string $name
     * @param string|null $seoTitle
     * @param string|null $seoDescription
     * @param string $code
     * @param ObjectTypeEnum $typeId
     */
    public function __construct(
        public int            $id,
        public ?string        $iconPath,
        public string         $name,
        public string         $code,
        public string|null    $seoTitle,
        public string|null    $seoDescription,
        public ObjectTypeEnum $typeId,
    )
    {
    }
}
