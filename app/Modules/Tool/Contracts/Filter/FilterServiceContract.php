<?php

namespace App\Modules\Tool\Contracts\Filter;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Tool\Dto\CustomField\CategoryFieldDto;
use App\Modules\Tool\Dto\FilterCustomFieldDto;
use App\Modules\Tool\Enum\CustomFieldInstanceEnum;

interface FilterServiceContract
{
    /**
     * @param ObjectTypeEnum $objectTypeEnum
     * @return CategoryFieldDto[]
     */
    public function getFilters(ObjectTypeEnum $objectTypeEnum): array;

    /**
     * @param FilterCustomFieldDto[] $filters
     * @return void
     */
    public function getObjectWithFilter(array $filters, CustomFieldInstanceEnum $customFieldInstanceEnum = CustomFieldInstanceEnum::OBJECT);
}
