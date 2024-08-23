<?php

namespace App\Modules\Tool\Dto\CustomField;

use App\Modules\Tool\Enum\Filter\CustomFieldTypeEnum;

class CustomFieldFiltersDto
{
    public function __construct(
        public int                 $id,
        public string              $name,
        public mixed               $value,
        public CustomFieldTypeEnum $fieldType,
        public ?string             $prefix = null,
    )
    {
    }
}
