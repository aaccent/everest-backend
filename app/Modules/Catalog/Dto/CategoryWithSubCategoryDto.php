<?php

namespace App\Modules\Catalog\Dto;

use App\Modules\Catalog\Enums\ObjectTypeEnum;

class CategoryWithSubCategoryDto
{

    /**
     * @param int $id
     * @param string $name
     * @param string|null $description
     * @param string $seoUrl
     * @param ObjectTypeEnum $type
     * @param ?string $imagePath
     * @param array $subCategories
     */
    public function __construct(
        public int            $id,
        public string         $name,
        public string|null    $description,
        public string         $seoUrl,
        public ObjectTypeEnum $type,
        public ?string        $imagePath,
        public array          $subCategories,
        public int            $count
    )
    {
    }
}
