<?php

namespace App\Modules\Location\Dto;

class LocationObjectDto
{
    public function __construct(
        public float $latitude,
        public float $longitude,
        public float $radius,
    )
    {
    }
}
