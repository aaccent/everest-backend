<?php

namespace App\Modules\Tool\tests\Feature;


use App\Modules\Location\Models\City\City;
use App\Modules\Location\Models\Country\Country;
use App\Modules\Tool\Models\Contact\Contact;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LocationTest extends TestCase
{
    use DatabaseTransactions;

    public function testGetCitiesWithIsOffice(): void
    {
        $this->withExceptionHandling();

        $country = Country::factory()->create();

        $city = City::factory()->create([
            'country_id' => $country->id,
        ]);

        Contact::factory()->create([
            'city_id' => $city->id,
        ]);

        $response = $this->postJson(route('location.get-cities', [
            'countryId' => $country->id,
        ]), [
            'isOffice' => false,
        ]);

        $expectedJson = [
            'data' => [
                "id" => $country->id,
                "name" => $country->name,
                "slug" => $country->slug,
                "cities" => [
                    [
                        "id" => $city->id,
                        "name" => $city->name,
                        "latitude" => $city->latitude,
                        "longitude" => $city->longitude
                    ]
                ]
            ],
            'message' => 'Успех',
        ];

        $response->assertOk();
        $response->assertJson($expectedJson);

//        $response->assertOk();
//
//        $response->assertJsonStructure([
//            'data' => [
//                'id',
//                'name',
//                'slug',
//                'cities' => [
//                    '*' => [
//                        'id',
//                        'name',
//                        'latitude',
//                        'longitude'
//                    ]
//                ]
//            ],
//            'message'
//        ]);
//
//        $this->assertEmpty($response->json('data')['cities']);
    }
}
