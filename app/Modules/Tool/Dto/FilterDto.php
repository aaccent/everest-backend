<?php

namespace App\Modules\Tool\Dto;

use App\Modules\Tool\Dto\CustomField\CategoryFieldDto;
use App\Modules\Tool\Enum\Filter\SortFilterEnum;

class FilterDto
{
    /**
     * @param CategoryFieldDto[] $filters
     * @param SortFilterEnum[] $sorts
     */
    public function __construct(
        public array $filters,
        public array $sorts,
    )
    {
    }
}
