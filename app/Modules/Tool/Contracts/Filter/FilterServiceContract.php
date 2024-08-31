<?php

namespace App\Modules\Tool\Contracts\Filter;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Tool\Dto\CustomField\CategoryFieldDto;
use App\Modules\Tool\Dto\FilterCustomFieldDto;
use App\Modules\Tool\Enum\Filter\CustomFieldInstanceEnum;
use App\Modules\Tool\Enum\Filter\SortFilterEnum;

interface FilterServiceContract
{
    /**
     * @param ObjectTypeEnum $objectTypeEnum
     * @param array $categoryPath
     * @return CategoryFieldDto[]
     */
    public function getFilters(ObjectTypeEnum $objectTypeEnum, ?array $categoryPath): array;

    public function getMainFilters(ObjectTypeEnum $objectTypeEnum): array;

    /**
     * @param FilterCustomFieldDto[] $filters
     * @return void
     */
    public function getObjectWithFilter(
        ?array $filters,
        SortFilterEnum  $sortType,
        CustomFieldInstanceEnum $customFieldInstanceEnum = CustomFieldInstanceEnum::OBJECT,
    );
}
