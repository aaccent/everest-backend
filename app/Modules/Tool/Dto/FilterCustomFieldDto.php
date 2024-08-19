<?php

namespace App\Modules\Tool\Dto;

class FilterCustomFieldDto
{
    public function __construct(
        public int          $customFieldId,
        public array|string $value
    )
    {
    }
}
