<?php

namespace App\Modules\Tool\Contracts\Filter;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Tool\Dto\FilterCustomFieldDto;
use App\Modules\Tool\Enum\Filter\CustomFieldInstanceEnum;
use App\Modules\Tool\Enum\Filter\SortFilterEnum;

interface FilterRepositoryContract
{
    /**
     * @param FilterCustomFieldDto[] $data
     * @return void
     */
    public function getObjectsByFilter(?array $data, ObjectTypeEnum $objectTypeEnum, SortFilterEnum $sortType, CustomFieldInstanceEnum $customFieldInstanceEnum, bool $rent = false);
}
