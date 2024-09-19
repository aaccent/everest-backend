<?php

namespace App\Modules\Location\Dto;

class GetCountryWithCitiesDto
{
    /**
     * @param CountryDto $country
     * @param CityDto[] $cities
     */
    public function __construct(
        public CountryDto $country,
        public array $cities,
    )
    {
    }
}
