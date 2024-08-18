<?php

namespace App\Modules\Tool\Dto\CustomField;

use App\Modules\Tool\Enum\Filter\CategoryFieldTypeEnum;

class CategoryFieldDto
{
    public function __construct(
        public CategoryFieldTypeEnum $id,
        public string                $name,
        public array                 $filters
    )
    {
    }
}
