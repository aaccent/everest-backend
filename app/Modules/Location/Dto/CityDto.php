<?php

namespace App\Modules\Location\Dto;

class CityDto
{
    public function __construct(
        public string $id,
        public string $name,
    )
    {
    }
}
