<?php

namespace App\Modules\Location\Contracts;

use App\Modules\Location\Dto\CountryDto;

interface CountryRepositoryContract
{
    public function getById(int $countryId): CountryDto;
}
