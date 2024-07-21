<?php

namespace App\Modules\Catalog\Dto;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use phpDocumentor\Reflection\Types\Integer;

class CategoryWithSubCategoryDto
{

    /**
     * @param int $id
     * @param string $name
     * @param string|null $seoTitle
     * @param string|null $seoDescription
     * @param string $seoUrl
     * @param ObjectTypeEnum $typeId
     * @param int $count
     * @param array $subCategories
     */
    public function __construct(
        public int            $id,
        public string         $name,
        public string|null    $seoTitle,
        public string|null    $seoDescription,
        public string         $seoUrl,
        public ObjectTypeEnum $typeId,
        public int            $count,
        public array          $subCategories,
    )
    {
    }
}
