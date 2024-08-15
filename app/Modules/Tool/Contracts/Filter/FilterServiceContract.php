<?php

namespace App\Modules\Tool\Contracts\Filter;

use App\Modules\Tool\Dto\FilterCustomFieldDto;

interface FilterServiceContract
{
    public function getFilters();

    /**
     * @param FilterCustomFieldDto[] $filters
     * @return void
     */
    public function getObjectWithFilter(array $filters);
}
