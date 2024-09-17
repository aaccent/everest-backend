<?php

namespace App\Modules\Location\Repositories;

use App\Modules\Location\Contracts\CityRepositoryContract;
use App\Modules\Location\Dto\CityDto;
use App\Modules\Location\Models\City\City;

class CityRepository implements CityRepositoryContract
{
    /**
     * @return CityDto[]
     */
    public function get(): array
    {
        return City::query()
            ->get()
            ->map(function (City $country) {
                return new CityDto(
                    id: $country->id,
                    name: $country->name,
                );
            })->toArray();
    }
}
