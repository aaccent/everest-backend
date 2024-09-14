<?php

namespace App\Modules\Tool\Dto\CustomField;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Tool\Enum\Filter\CategoryFieldTypeEnum;
use App\Modules\Tool\Enum\Filter\CustomFieldInstanceEnum;
use App\Modules\Tool\Enum\Filter\CustomFieldTypeEnum;

class CustomFieldDto
{
    public function __construct(
        public int                     $id,
        public string                  $name,
        public CategoryFieldTypeEnum   $categoryFieldId,
        public null|bool|int|float     $value,
        public CustomFieldTypeEnum     $fieldType,
        public ?ObjectTypeEnum         $objectType,
        public CustomFieldInstanceEnum $instanceType,
        public ?string                 $prefix,
    )
    {
    }
}
