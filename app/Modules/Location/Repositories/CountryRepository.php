<?php

namespace App\Modules\Location\Repositories;

use App\Modules\Location\Contracts\CountryRepositoryContract;
use App\Modules\Location\Dto\CountryDto;
use App\Modules\Location\Models\Country\Country;
use Exception;
use Illuminate\Contracts\Queue\EntityNotFoundException;

class CountryRepository implements CountryRepositoryContract
{
    public function getById(int $countryId): CountryDto
    {
        $country = Country::query()
            ->where('id', $countryId)
            ->first();

        if (is_null($country)) {
            throw new \RuntimeException();
        }

        return new CountryDto(
            id: $country->id,
            name: $country->name,
            slug: $country->slug,
        );
    }
}
