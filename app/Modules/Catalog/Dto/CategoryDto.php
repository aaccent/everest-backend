<?php

namespace App\Modules\Catalog\Dto;

use App\Modules\Catalog\Enums\ObjectTypeEnum;

class CategoryDto
{

    /**
     * @param int $id
     * @param string|null $iconPath
     * @param string $name
     * @param string $code
     * @param string|null $seoTitle
     * @param string|null $seoDescription
     * @param ObjectTypeEnum $typeId
     * @param int $count
     */
    public function __construct(
        public int            $id,
        public ?string        $iconPath,
        public string         $name,
        public string         $code,
        public string|null    $seoTitle,
        public string|null    $seoDescription,
        public ObjectTypeEnum $typeId,
        public int            $count
    )
    {
    }
}
