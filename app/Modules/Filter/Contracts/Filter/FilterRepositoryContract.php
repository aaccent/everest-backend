<?php

namespace App\Modules\Filter\Contracts\Filter;

use App\Modules\Tool\Dto\FilterCustomFieldDto;
use App\Modules\Tool\Enum\Filter\CustomFieldInstanceEnum;
use App\Modules\Tool\Enum\Filter\SortFilterEnum;

interface FilterRepositoryContract
{
    /**
     * @param FilterCustomFieldDto[] $data
     * @return void
     */
    public function getObjectsByFilter(?array $data, SortFilterEnum $sortType, CustomFieldInstanceEnum $customFieldInstanceEnum, bool $rent = false);
}
