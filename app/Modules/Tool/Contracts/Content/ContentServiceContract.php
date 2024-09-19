<?php

namespace App\Modules\Tool\Contracts\Content;

use App\Modules\Catalog\Dto\ObjectDto;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDto;
use App\Modules\Location\Dto\CityDto;
use App\Modules\Location\Dto\GetCountryWithCitiesDto;


interface ContentServiceContract
{
    /**
     * @return array<NewBuildingDto>
     */
    public function getNewBuildings(): array;

    /**
     * @return array<ObjectDto>
     */
    public function getNewObjects(): array;

    /**
     * @return CityDto[]
     */
    public function getCity(int $countryId): GetCountryWithCitiesDto;
}
