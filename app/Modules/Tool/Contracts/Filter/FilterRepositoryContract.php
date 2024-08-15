<?php

namespace App\Modules\Tool\Contracts\Filter;

use App\Modules\Tool\Dto\FilterCustomFieldDto;

interface FilterRepositoryContract
{
    /**
     * @param FilterCustomFieldDto[] $data
     * @return void
     */
    public function getObjectsByFilter(array $data);
}
