<?php

namespace App\Modules\Location\Dto;

class CountryDto
{
    public function __construct(
        public string $id,
        public string $name,
        public string $slug,
    )
    {
    }
}
