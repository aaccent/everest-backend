<?php

namespace App\Modules\Tool\tests\Feature;

use App\Modules\Location\Models\City\City;
use App\Modules\Location\Models\Country\Country;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LocationTest extends TestCase
{
    use DatabaseTransactions;

    public function testGetCitiesWithIsOffice(): void
    {
        $country = Country::factory()->create();

        City::factory()->create([
            'country_id' => $country->id,
        ]);

        $response = $this->get(route('location.get-cities', [
            'countryId' => $country->id,
            'isOffice' => true
        ]));

        $response->assertOk();

        $response->assertJsonStructure([
            'data' => [
                'id',
                'name',
                'slug',
                'cities' => [
                    '*' => [
                        'id',
                        'name',
                        'latitude',
                        'longitude'
                    ]
                ]
            ],
            'message'
        ]);

        $this->assertEmpty($response->json('data')['cities']);
    }
}
