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
    public function getByCountryId(int $countryId, bool $isOffice): array
    {
        return City::query()
            ->where('country_id', $countryId)
            ->when($isOffice, function ($query) use ($countryId) {
                $query->whereHas('contacts');
            })
            ->get()
            ->map(function (City $country) {
                return new CityDto(
                    id: $country->id,
                    name: $country->name,
                    latitude: $country->latitude,
                    longitude: $country->longitude
                );
            })->toArray();
    }
}
