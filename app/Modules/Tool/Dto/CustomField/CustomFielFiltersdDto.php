<?php

namespace App\Modules\Tool\Dto\CustomField;

class CustomFielFiltersdDto
{
    public function __construct(
        public string $name,
        public array  $value
    )
    {
    }
}
