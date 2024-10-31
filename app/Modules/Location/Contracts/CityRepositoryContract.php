<?php

namespace App\Modules\Location\Contracts;

use App\Modules\Location\Dto\CityDto;

interface CityRepositoryContract
{
    /**
     * @return CityDto[]
     */
    public function getByCountryId(int $countryId, bool $isOffice): array;
}
